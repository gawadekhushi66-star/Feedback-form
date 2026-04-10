const stars = document.querySelectorAll(".star");
const ratingValue = document.getElementById("ratingValue");

stars.forEach((star, index) => {
    star.addEventListener("click", () => {
        ratingValue.value = index + 1;

        stars.forEach((s, i) => {
            s.classList.toggle("active", i <= index);
        });
    });
});