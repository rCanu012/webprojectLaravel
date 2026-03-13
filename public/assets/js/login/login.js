import { checkUsername,checkPassword } from "{{asset(assets/js/js_func.js)}}";

function initValidation() {
    const saveBtn = document.getElementById("js_login-Btn");

    saveBtn.addEventListener("click", function(event) {
        if (!areInputsValid()) {
            event.preventDefault();
            console.log("Error in form");
        }
    });
}

function areInputsValid() {
    let nbError = 0;
    nbError += checkUsername("js_login-username");
    nbError += checkPassword("js_login-pwd");
    
    if (nbError > 0) {
        return false;
    }
    else {
        return true;
    }
}

initValidation();