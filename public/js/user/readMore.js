function openPopup() {
    document.getElementById("commentPopup").style.display = "flex";
}

function closePopup() {
    document.getElementById("commentPopup").style.display = "none";
}

function submitComment() {
    window.location.href = "/user/news/1";
}

let likeClicked = false;
let likeCount = 0;
let shareCount = 0;
let commentCount = 0;

function likePost() {
    const icon = document.getElementById("likeIcon");
    const count = document.getElementById("likeCount");

    if (!likeClicked) {
        likeCount++;
        icon.classList.remove("bi-heart");
        icon.classList.add("bi-heart-fill");
        icon.style.color = "red";
        likeClicked = true;
    } else {
        likeCount--;
        icon.classList.remove("bi-heart-fill");
        icon.classList.add("bi-heart");
        icon.style.color = "black";
        likeClicked = false;
    }

    count.textContent = likeCount;
}

function sharePost() {
    shareCount++;
    document.getElementById("shareCount").textContent = shareCount;
}

function commentPost() {
    commentCount++;
    document.getElementById("commentCount").textContent = commentCount;
}
