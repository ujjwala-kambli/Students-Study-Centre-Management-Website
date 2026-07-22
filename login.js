function selectRole(role, element){
    document.getElementById("role").value = role;

    let buttons = document.querySelectorAll(".role-btn");
    buttons.forEach(btn => btn.classList.remove("active"));

    element.classList.add("active");
}