document.querySelectorAll(".membership-toggle").forEach(btn=>{
btn.addEventListener("click",()=>{
btn.nextElementSibling.classList.toggle("d-none");
});
});