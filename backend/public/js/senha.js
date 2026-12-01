document.querySelectorAll(".olhinho-senha").forEach((botao) => {
    botao.addEventListener("click", () => {
        const campo = botao.closest(".campo-senha").querySelector("input");
        const mostrar = campo.type === "password";

        campo.type = mostrar ? "text" : "password";
        botao.setAttribute("aria-label", mostrar ? "Ocultar senha" : "Mostrar senha");
        botao.setAttribute("aria-pressed", String(mostrar));
        botao.querySelector(".risco-senha").style.display = mostrar ? "" : "none";
    });
});
