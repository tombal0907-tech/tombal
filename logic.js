let cookies = 0; 
let george = document.querySelector("#george")
george.addEventListener("click", function(){
    cookies = cookies + 1;
    document.querySelector("#cookie").textContent = "Cookies: " + cookies;
});