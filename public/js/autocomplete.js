document.getElementById("receiver_name").addEventListener("input", function () {
    const query = this.value;
    const suggestions = document.getElementById("suggestions");

    if (query.length < 2) {
        suggestions.innerHTML = '';
        return;
    }

    fetch(`/private/tutee/search_users.php?q=${encodeURIComponent(query)}`)
        .then(res => res.json())
        .then(data => {
            suggestions.innerHTML = '';
            data.forEach(name => {
                const li = document.createElement("li");
                li.textContent = name;
                li.addEventListener("click", () => {
                    document.getElementById("receiver_name").value = name;
                    suggestions.innerHTML = '';
                });
                suggestions.appendChild(li);
            });
        });
});