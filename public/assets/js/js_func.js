export function checkInput(index) {
    const input = document.getElementById(index);
    const errorMessage = document.querySelector(`#${index}-em`);

    if (input.value == "") {
        errorMessage.classList.remove("titanic");
        return 1;
    }
    else {
        errorMessage.classList.add("titanic");
        return 0;
    }
}

export function checkUsername(index) {
    let error = checkInput(index);
    if (error == 1) {
        return 1;
    }
    const input = document.getElementById(index);
    const errorMessage = document.querySelector(`#${index}-em`);
    if (input.value.length < 3 || input.value.length > 15) {
        errorMessage.classList.remove("titanic");
        return 1;
    }
    else {
        errorMessage.classList.add("titanic");
        return 0;
    }
}

export function checkPassword(index) {
    let error = checkInput(index);
    if (error == 1) {
        return 1;
    }
    const input = document.getElementById(index);
    const errorMessage = document.querySelector(`#${index}-em`);

    const password = input.value;
    const passwordRegex = /^(?=.*[A-Z])(?=.*[!@#$%^&*(),.?":{}|<>_\-]).{8,16}$/;

    if (!passwordRegex.test(password)) {
        errorMessage.classList.remove("titanic");
        return 1;
    } 
    else {
        errorMessage.classList.add("titanic");
        return 0;
    }
}

export function checkConfirmPassword(index, indexPassword) {
    const password = document.getElementById(indexPassword);
    const confirmPassword = document.getElementById(index);
    const errorMessage = document.querySelector(`#${index}-em`);

    if (password.value !== confirmPassword.value) {
        errorMessage.classList.remove("titanic");
        return 1;
    } 
    else {
        errorMessage.classList.add("titanic");
        return 0;
    }
}

export function checkName(index) {
    let error = checkInput(index);
    if (error == 1) {
        return 1;
    }
    const input = document.getElementById(index);
    const errorMessage = document.querySelector(`#${index}-em`);

    const name = input.value;
    const nameRegex = /^[A-Za-zâêûîôäëüïöéèà'çù -]{2,50}$/;

    if (!nameRegex.test(name)) {
        errorMessage.classList.remove("titanic");
        return 1;
    } else {
        errorMessage.classList.add("titanic");
        return 0;
    }
}

export function checkEmail(index) {
    let error = checkInput(index);
    if (error == 1) {
        return 1;
    }
    const input = document.getElementById(index);
    const errorMessage = document.querySelector(`#${index}-em`);

    const email = input.value;
    const emailRegex = /^[A-Za-z0-9._-]+@[A-Za-z0-9.-]+\.[A-Za-z]{2,6}$/;

    if (!emailRegex.test(email)) {
        errorMessage.classList.remove("titanic");
        return 1;
    } else {
        errorMessage.classList.add("titanic");
        return 0;
    }
}

export function checkPhone(index) {
    let error = checkInput(index);
    if (error == 1) {
        return 1;
    }
    const input = document.getElementById(index);
    const errorMessage = document.querySelector(`#${index}-em`);

    const phone = input.value;
    const phoneRegex = /^[0-9]{10}$/;

    if (!phoneRegex.test(phone)) {
        errorMessage.classList.remove("titanic");
        return 1;
    } else {
        errorMessage.classList.add("titanic");
        return 0;
    }
}

export function checkTeam(index) {
    let error = checkInput(index);
    if (error == 1) {
        return 1;
    }
    const input = document.getElementById(index);
    const errorMessage = document.querySelector(`#${index}-em`);

    const team = input.value;
    const teamRegex = /^[A-Za-zâêûîôäëüïöéèàçùÀÂÉÈÎÔÛÜ '-]{2,50}(?:\s*,\s*[A-Za-zâêûîôäëüïöéèàçùÀÂÉÈÎÔÛÜ '-]{2,50})*$/;

    if (!teamRegex.test(team)) {
        errorMessage.classList.remove("titanic");
        return 1;
    } else {
        errorMessage.classList.add("titanic");
        return 0;
    }
}

export function checkRole(radioName) {
    const input = document.querySelector(`input[name="${radioName}"]:checked`);
    const errorMessage = document.querySelector(`#${radioName}-em`);

    if (!input) {
        errorMessage.classList.remove("titanic");
        return 1;
    } 
    else {
        errorMessage.classList.add("titanic");
        return 0;
    }
}