document
    .getElementById("createForm")
    .addEventListener("submit", async function (e) {
        e.preventDefault();

        const form = e.target;
        const errorMessage = document.getElementById("errorMessage");
        const successMessage = document.getElementById("successMessage");
        errorMessage.textContent = "";
        successMessage.textContent = "";

        const formData = new FormData(form);

        try {
            const response = await fetch(form.action, {
                method: "POST",
                headers: {
                    "X-CSRF-TOKEN": formData.get("_token"),
                    Accept: "application/json",
                },
                body: formData,
            });

            const result = await response.json();

            if (!response.ok || result.success === false) {
                // tampilkan error
                if (result.errors) {
                    let messages = [];
                    for (let key in result.errors)
                        messages.push(result.errors[key].join(", "));
                    errorMessage.textContent = messages.join(" | ");
                } else {
                    errorMessage.textContent =
                        result.message || "Create account gagal.";
                }
                return;
            }

            // sukses → redirect
            successMessage.textContent = result.message;
            setTimeout(() => {
                window.location.href = result.redirect;
            }, 1000);
        } catch (err) {
            console.error(err);
            errorMessage.textContent = "Terjadi kesalahan. Coba lagi.";
        }
    });
