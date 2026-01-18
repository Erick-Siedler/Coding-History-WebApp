document.addEventListener("DOMContentLoaded", () => {
    const verSel = document.getElementById("verSel");
    const verDesc = document.getElementById("verDesc");

    if (!verSel || !verDesc) return;

    verSel.addEventListener("change", () => {
        const selectedOption = verSel.options[verSel.selectedIndex];

        const description = selectedOption.dataset.description;

        verDesc.textContent = description || "Sem descrição disponível";
    });
});