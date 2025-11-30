<?php
// app/Http/Controllers/SearchController.php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\News;
use Illuminate\Support\Str;

class SearchController extends Controller
{
    // Search untuk public (yang sudah ada) - hanya approved/published
    public function search(Request $request)
    {
        return $this->performSearch($request, 'search', true);
    }

    // Search untuk admin - semua status termasuk waiting
    public function adminSearch(Request $request)
    {
        return $this->performSearch($request, 'admin.search', false);
    }

    // Search untuk user - hanya approved/published
    public function userSearch(Request $request)
    {
        return $this->performSearch($request, 'user.search', true);
    }

    // Method utama untuk pencarian
    private function performSearch(Request $request, $viewName, $onlyApproved = false)
    {
        $keyword = $request->input('keyword', '');
        
        $results = collect();
        
        if (!empty($keyword)) {
            // Split keyword menjadi array kata-kata (trim spasi)
            $keywords = array_filter(preg_split('/\s+/', $keyword));
            
            // Cari berita berdasarkan judul atau konten
            $query = News::with('user')
                ->where(function($query) use ($keywords) {
                    foreach ($keywords as $word) {
                        $query->orWhere('title', 'like', '%' . $word . '%')
                              ->orWhere('konten', 'like', '%' . $word . '%');
                    }
                });
            
            // Filter berdasarkan status untuk public/user search
            if ($onlyApproved) {
                $query->where(function($q) {
                    $q->where('status', 'approved')
                      ->orWhere('status', 'published')
                      ->orWhereNull('status'); // Untuk backward compatibility dengan data lama
                });
            }
            
            $newsResults = $query->orderBy('postDate', 'desc')->get();
            
            // Proses setiap hasil untuk mendapatkan kalimat yang mengandung keyword
            $results = $newsResults->map(function($news) use ($keywords) {
                $matchedSentences = $this->extractSentencesWithKeywords($news->konten, $keywords);
                
                // Jika tidak ada match di konten, tapi ada di judul, ambil kalimat pertama
                if ($matchedSentences->isEmpty() && $this->titleContainsAnyKeyword($news->title, $keywords)) {
                    $firstSentence = $this->getFirstSentence($news->konten);
                    if ($firstSentence) {
                        $matchedSentences->push($firstSentence);
                    }
                }
                
                $news->matched_sentences = $matchedSentences;
                return $news;
            })->filter(function($news) use ($keywords) {
                // Hanya tampilkan yang punya matched sentences atau judul yang match
                return !$news->matched_sentences->isEmpty() || 
                       $this->titleContainsAnyKeyword($news->title, $keywords);
            });
        }
        
        return response(view($viewName, [
            'results' => $results,
            'keyword' => $keyword
        ]))
            ->header('Cache-Control', 'no-cache, no-store, must-revalidate, max-age=0')
            ->header('Pragma', 'no-cache')
            ->header('Expires', '0');
    }
    
    // Method lainnya tetap sama...
    public static function highlightKeyword($text, $keyword)
    {
        if (empty($keyword) || empty(trim($text))) {
            return $text;
        }
        
        // Split keyword menjadi array kata-kata (trim spasi)
        $keywords = array_filter(preg_split('/\s+/', $keyword));
        
        foreach ($keywords as $word) {
            if (empty(trim($word))) continue;
            
            // Escape karakter khusus regex
            $pattern = preg_quote($word, '/');
            
            // Highlight partial matches TAPI tanpa word boundaries
            $text = preg_replace(
                "/($pattern)/i",
                '<b>$1</b>',
                $text
            );
        }
        
        return $text ?: $text;
    }
    
    private function extractSentencesWithKeywords($content, $keywords)
    {
        if (empty($keywords) || empty($content)) {
            return collect();
        }
        
        // Split konten menjadi kalimat
        $sentences = preg_split('/(?<=[.?!])\s+/', $content, -1, PREG_SPLIT_NO_EMPTY);
        
        $matchedSentences = collect();
        
        foreach ($sentences as $sentence) {
            // Cek apakah kalimat mengandung salah satu keyword (case insensitive)
            foreach ($keywords as $word) {
                if (stripos($sentence, $word) !== false) {
                    $matchedSentences->push($sentence);
                    
                    // Batasi maksimal 2 kalimat yang ditampilkan
                    if ($matchedSentences->count() >= 2) {
                        break 2;
                    }
                    break;
                }
            }
        }
        
        return $matchedSentences;
    }
    
    private function titleContainsAnyKeyword($title, $keywords)
    {
        foreach ($keywords as $word) {
            if (stripos($title, $word) !== false) {
                return true;
            }
        }
        return false;
    }
    
    private function getFirstSentence($content)
    {
        if (empty($content)) {
            return null;
        }
        
        $sentences = preg_split('/(?<=[.?!])\s+/', $content, 2, PREG_SPLIT_NO_EMPTY);
        return $sentences[0] ?? null;
    }
}