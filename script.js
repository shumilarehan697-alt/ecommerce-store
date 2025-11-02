// HAMBURGER MENU
function toggleMenu(){
    document.querySelector(".nav-left").classList.toggle("active");
    document.querySelector(".nav-right").classList.toggle("active");
}

// SEARCH BAR
function searchProducts(){
    const query = document.getElementById("searchInput").value.trim();
    if(query === ""){
        alert("Please type a product name");
        return;
    }
    alert("You searched for: " + query + "\n(Implement real search in JS/PHP)");
}

// LOGIN MODAL
function openLogin(){
    document.getElementById("loginModal").style.display = "flex";
}
function closeLogin(){
    document.getElementById("loginModal").style.display = "none";
}

// REGISTER MODAL
function openRegister(){
    document.getElementById("registerModal").style.display = "flex";
}
function closeRegister(){
    document.getElementById("registerModal").style.display = "none";
}

// NEWSLETTER SUBSCRIBE
function subscribeNewsletter(){
    const email = document.getElementById("newsletterEmail").value.trim();
    if(email === ""){
        alert("Please enter your email");
        return;
    }
    alert("Thank you for subscribing: " + email);
    document.getElementById("newsletterEmail").value = "";
}
// Toggle mobile navbar
function toggleMenu(){
    document.querySelector(".nav-links").classList.toggle("active");
}

// Update cart count
function updateCartCount(){
    const countEl = document.getElementById('cart-count');
    if(!countEl) return;
    let count = 0;
    if(sessionStorage.getItem('cart')){
        const cart = JSON.parse(sessionStorage.getItem('cart'));
        count = Object.values(cart).reduce((a,b)=>a+b,0);
    }
    countEl.innerText = count;
}

// Call on load
updateCartCount();

// Newsletter subscription (demo)
function subscribeNewsletter(){
    const email = document.getElementById('newsletterEmail').value;
    if(email==''){
        alert("Enter your email");
        return;
    }
    alert("Subscribed: "+email);
    document.getElementById('newsletterEmail').value='';
}

// Dark mode toggle
function toggleDarkMode(){
    document.body.classList.toggle('dark-mode');
}
// DARK MODE TOGGLE
function toggleDarkMode(){
    document.body.classList.toggle('dark-mode');
}

// Optional: save preference
if(localStorage.getItem('dark-mode')==='true'){
    document.body.classList.add('dark-mode');
}

document.getElementById('dark-mode-btn')?.addEventListener('click',()=>{
    toggleDarkMode();
    localStorage.setItem('dark-mode', document.body.classList.contains('dark-mode'));
});
// Mobile Menu
function toggleMenu(){
    document.querySelector(".nav-links").classList.toggle("active");
}

// Dark Mode Toggle
function toggleDarkMode(){
    document.body.classList.toggle('dark-mode');
    localStorage.setItem('dark-mode', document.body.classList.contains('dark-mode'));
}

// Load preference
if(localStorage.getItem('dark-mode')==='true'){
    document.body.classList.add('dark-mode');
}

// Cart System (Simple Demo using LocalStorage)
document.querySelectorAll('.btn-add').forEach(button=>{
    button.addEventListener('click',()=>{
        const card = button.closest('.product-card');
        const name = card.querySelector('h3').innerText;
        const price = parseFloat(card.querySelector('p').innerText.replace('$',''));
        const qty = parseInt(card.querySelector('.quantity').value);
        let cart = JSON.parse(localStorage.getItem('cart')||'{}');
        if(cart[name]) cart[name].qty += qty;
        else cart[name] = {price:price, qty:qty};
        localStorage.setItem('cart', JSON.stringify(cart));
        updateCartCount();
        alert(`${qty} ${name} added to cart`);
    });
});

function updateCartCount(){
    const cart = JSON.parse(localStorage.getItem('cart')||'{}');
    let count = Object.values(cart).reduce((a,b)=>a+b.qty,0);
    document.getElementById('cart-count').innerText = count;
}

updateCartCount();
// Mobile Menu
function toggleMenu(){document.querySelector(".nav-links").classList.toggle("active");}

// Dark Mode
function toggleDarkMode(){
    document.body.classList.toggle('dark-mode');
    localStorage.setItem('dark-mode', document.body.classList.contains('dark-mode'));
}
if(localStorage.getItem('dark-mode')==='true'){document.body.classList.add('dark-mode');}

// Cart Demo with LocalStorage
function updateCartCount(){
    const cart = JSON.parse(localStorage.getItem('cart')||'{}');
    let count = Object.values(cart).reduce((a,b)=>a+b.qty,0);
    document.getElementById('cart-count').innerText=count;
}
updateCartCount();

document.querySelectorAll('.btn-add').forEach(btn=>{
    btn.addEventListener('click',()=>{
        const card=btn.closest('.product-card, .product-detail');
        const name=card.querySelector('h2,h3').innerText;
        const price=parseFloat(card.querySelector('p').innerText.replace('$',''));
        const qty=parseInt(card.querySelector('.quantity').value);
        let cart=JSON.parse(localStorage.getItem('cart')||'{}');
        if(cart[name]) cart[name].qty+=qty;
        else cart[name]={price:price, qty:qty};
        localStorage.setItem('cart', JSON.stringify(cart));
        updateCartCount();
        alert(`${qty} ${name} added to cart`);
    });
});

// Cart Page Dynamic Table
const cartTable=document.getElementById('cart-table');
if(cartTable){
    const cart=JSON.parse(localStorage.getItem('cart')||'{}');
    let total=0;
    for(let item in cart){
        const subtotal=cart[item].price*cart[item].qty;
        total+=subtotal;
        const row=cartTable.insertRow();
        row.innerHTML=`<td>${item}</td>
        <td><input
