/* ==========================================
   Velvet Gems - JavaScript
========================================== */

// Welcome Message
window.onload = function () {
    console.log("Welcome to Velvet Gems");
};

// ===============================
// Search Function
// ===============================

const searchInput = document.getElementById("searchInput");

if (searchInput) {

    searchInput.addEventListener("keyup", function () {

        let filter = searchInput.value.toLowerCase();

        let products = document.querySelectorAll(".product-card");

        products.forEach(function (product) {

            let title = product.querySelector("h3").innerText.toLowerCase();

            if (title.includes(filter)) {

                product.style.display = "block";

            } else {

                product.style.display = "none";

            }

        });

    });

}

// ===============================
// Shop Now Button
// ===============================

const shopButton = document.querySelector(".shop-btn");

if (shopButton) {

    shopButton.addEventListener("click", function () {

        console.log("Shop Now Clicked");

    });

}

// ===============================
// Wishlist Button
// ===============================

const wishlistButtons = document.querySelectorAll(".wish-btn");

wishlistButtons.forEach(function(button){

    button.addEventListener("click", function(){

               showWishlistMessage();

    });

});

// ===============================
// Cart Button
// ===============================

const cartButtons = document.querySelectorAll(".cart-btn");

cartButtons.forEach(function(button){

    button.addEventListener("click", function(){

        showCartMessage();

    });

});

// ===============================
// Product Hover Animation
// ===============================

const cards = document.querySelectorAll(".product-card");

cards.forEach(function(card){

    card.addEventListener("mouseenter", function(){

        card.style.transform = "translateY(-10px)";
        card.style.transition = "0.3s";

    });

    card.addEventListener("mouseleave", function(){

        card.style.transform = "translateY(0px)";

    });

});

// ===============================
// Smooth Scroll
// ===============================

document.querySelectorAll('a[href^="#"]').forEach(function(anchor){

    anchor.addEventListener("click", function(e){

        e.preventDefault();

        const target = document.querySelector(this.getAttribute("href"));

        if(target){

            target.scrollIntoView({

                behavior: "smooth"

            });

        }

    });

});

// ===============================
// Newsletter Form
// ===============================

const newsletterForm = document.querySelector(".newsletter form");

if(newsletterForm){

    newsletterForm.addEventListener("submit", function(e){

        e.preventDefault();

        alert("Thank you for subscribing to Velvet Gems!");

        newsletterForm.reset();

    });

}

// ===============================
// Navbar Shadow on Scroll
// ===============================

window.addEventListener("scroll", function(){

    const navbar = document.querySelector(".navbar");

    if(window.scrollY > 50){

        navbar.style.boxShadow = "0px 5px 20px rgba(0,0,0,0.15)";

    }

    else{

        navbar.style.boxShadow = "0px 4px 15px rgba(0,0,0,0.08)";

    }

});

// ===============================
// Active Menu Highlight
// ===============================

const menuLinks = document.querySelectorAll(".nav-links a");

menuLinks.forEach(function(link){

    link.addEventListener("click", function(){

        menuLinks.forEach(function(item){

            item.classList.remove("active");

        });

        this.classList.add("active");

    });

});

// ===============================
// End of JavaScript
// ===============================
function searchProduct() {

    var search = document.getElementById("searchInput").value.toLowerCase().trim();

    if (search == "ring" || search == "rings") {
        window.location.href = "rings.php";
    }
    else if (search == "pendant" || search == "pendants") {
        window.location.href = "pendants.php";
    }
    else if (search == "earring" || search == "earrings") {
        window.location.href = "earrings.php";
    }
    else if (search == "bracelet" || search == "bracelets") {
        window.location.href = "bracelets.php";
    }
    else {
    }

}
function showCartMessage(){

    let msg = document.createElement("div");

    msg.innerHTML = "Added to cart ❤️";

    msg.className = "cart-message";

    document.body.appendChild(msg);

    setTimeout(function(){
        msg.remove();
    },2000);

}
function showWishlistMessage(){

    let msg = document.createElement("div");

    msg.innerHTML = "Added to wishlist ❤️";

    msg.className = "wishlist-message";

    document.body.appendChild(msg);

    setTimeout(function(){
        msg.remove();
    },2000);

}
