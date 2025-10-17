// Autofill remembered username
window.onload = function() {
    const rememberedUser = getCookie("remembered_user");
    if (rememberedUser) {
        document.getElementById('username').value = rememberedUser;
        document.getElementById('remember_me').checked = true;
    }

    // CAPTCHA
    const num1 = Math.floor(Math.random() * 10) + 1;
    const num2 = Math.floor(Math.random() * 10) + 1;
    document.getElementById('captchaQuestion').textContent = `What is ${num1} + ${num2}?`;

    // Save answer in session (via hidden input)
    fetch("set_captcha.php?answer=" + (num1 + num2));
};

function getCookie(name) {
    const value = "; " + document.cookie;
    const parts = value.split("; " + name + "=");
    if (parts.length === 2) return parts.pop().split(";").shift();
}
