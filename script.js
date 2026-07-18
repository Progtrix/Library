const slike = ["book1.jpg", "book2.jpg", "book3.jpg", "book4.jpg", "book5.jpg", "book6.jpg", "book7.jpg", "book8.jpg"]
const imgs = document.querySelectorAll(".resultContainer img")

imgs.forEach(img => {
    const randomIndex = Math.floor(Math.random() * slike.length)
    img.src = "./src/" + slike[randomIndex]
})
const mainImgs = document.querySelectorAll(".mainLeft img"); 

mainImgs.forEach(slika => {
    const rand = Math.floor(Math.random() * slike.length);
    slika.src = "./src/" + slike[rand];
});


document.querySelectorAll(".resultContainer").forEach(card => {
    card.addEventListener("click", () => {
        const id = card.getAttribute("data-id");
        if(id) {
            window.location.href = "book.php?id=" + id;
        } else {
            console.error("ID nije pronadjen za ovu karticu.");
        }
    });
});
