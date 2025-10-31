const bellBtn = document.getElementById("bell-btn");
const notiBox = document.getElementById("notifications");

bellBtn.addEventListener("click", (e) => {
  e.preventDefault(); 
  notiBox.classList.toggle("active");
});


document.addEventListener("click", (e) => {
  if (!bellBtn.contains(e.target) && !notiBox.contains(e.target)) {
    notiBox.classList.remove("active");
  }
});

