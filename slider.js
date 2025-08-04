let slideIndex = 0;
const slides = document.querySelectorAll('.slide');
const totalSlides = slides.length;

function showSlides() {
    for (let i = 0; i < totalSlides; i++) {
        slides[i].style.display = 'none';  
    }
    slideIndex++;
    if (slideIndex > totalSlides) {slideIndex = 1}    
    slides[slideIndex - 1].style.display = 'block';  
    setTimeout(showSlides, 3000); // Muda a imagem a cada 3 segundos
}

function changeSlide(n) {
    slideIndex += n;
    if (slideIndex < 1) { slideIndex = totalSlides; }
    if (slideIndex > totalSlides) { slideIndex = 1; }
    currentSlide(slideIndex - 1);
}

function currentSlide(n) {
    slideIndex = n;
    for (let i = 0; i < totalSlides; i++) {
        slides[i].style.display = 'none';  
    }
    slides[slideIndex].style.display = 'block';  
}

showSlides();
