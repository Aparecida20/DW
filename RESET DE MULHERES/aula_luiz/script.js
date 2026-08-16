// script.js

// Espera o carregamento da página
document.addEventListener("DOMContentLoaded", function () {
  
  // Seleciona o formulário
  const form = document.querySelector("form");

  // Adiciona evento de envio
  form.addEventListener("submit", function (event) {
    event.preventDefault(); // evita recarregar a página

    const usuario = document.getElementById("usuario").value.trim();
    const senha = document.getElementById("senha").value.trim();
    const perfil = document.getElementById("perfil").value;

    if (usuario === "" || senha === "") {
      alert("Por favor, preencha todos os campos!");
      return;
    }

    // Exemplo de ação após login
    alert(`Bem-vinda, ${usuario}! Perfil selecionado: ${perfil === "1" ? "Participante" : "Mentora"}`);
    
    // Aqui você pode redirecionar para outra página:
    // window.location.href = "dashboard.html";
  });

  // Adiciona evento ao botão reset
  form.addEventListener("reset", function () {
    alert("Formulário limpo!");
  });
});
