document.addEventListener("DOMContentLoaded", () => {
    const searchBtn = document.querySelector("button");
    const subjectSelect = document.getElementById("subject");
    const tutorCards = document.querySelectorAll(".tutorCard");
    const noResultsMessage = document.createElement("p");

    // Adicionar mesnagem de "sem resultados"
    noResultsMessage.textContent = "No tutor found";
    noResultsMessage.style.display = "none"; // Inicialmente escondido
    noResultsMessage.classList.add("no-results-message"); // Adiciona a classe CSS
    
    document.body.appendChild(noResultsMessage);

    searchBtn.addEventListener("click", () => {
        const selectedSubject = subjectSelect.value.trim().toLowerCase();
        
        // Verifica se o valor selecionado não é vazio ou "clear"
        let anyVisible = false;

        tutorCards.forEach(card => {
            const subjectText = card.querySelector("p:nth-of-type(1)").innerText.trim().toLowerCase();
            
            // Mostrar ou esconder cartões com base no filtro
            if (selectedSubject === "clear" || subjectText.includes(selectedSubject)) {
                card.style.display = "flex";
                anyVisible = true; // Pelo menos um cartão está visível
            } else {
                card.style.display = "none";
            }
        });

        // Exibir ou ocultar a mensagem de "sem resultados"
        if (!anyVisible) {
            noResultsMessage.style.display = "block";
        } else {
            noResultsMessage.style.display = "none";
        }
    });
});