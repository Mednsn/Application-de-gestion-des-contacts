document.forms['contacts'].addEventListener("submit", (e) => {
    let form = e.target;
    let isvalide = true;
    if (form.contactname.value.length < 3) {

        document.getElementById("contactname").style.borderColor = "red";
    
        isvalide = false;
    }else{
        document.getElementById("contactname").style.borderColor = "gred";
     

    }
    let regexemeil = /^[a-zA-Z]+(\.[a-zA-Z]+)*@[a-zA-Z]+(\.[a-zA-Z]{2,4})+$/;
    if (form.email.value.length < 10) {

        document.getElementById("email").style.borderColor = "red";
  
        isvalide = false;
    }else{
        document.getElementById("email").style.borderColor = "gred";

    }
    if (regexemeil.test(form.email.value)) {
        document.getElementById("email").style.borderColor = "red";

        isvalide = false;
    }else{
        document.getElementById("email").style.borderColor = "gred";

    }
    const phoneRegex =/^[0-9]{10,12}$/;
    if (phoneRegex.test(form.telephone.value)) {
        document.getElementById("telephone").style.borderColor = "red";

        isvalide = false;
    }else{
        document.getElementById("telephone").style.borderColor = "gred";

    }
    if (form.telephone.value.length < 3) {
        document.getElementById("telephone").style.borderColor = "red";

        isvalide = false;
    }else{
        document.getElementById("telephone").style.borderColor = "gred";

    }
    if (form.adress.value.length > 255) {
        document.getElementById("adress").style.borderColor = "red";

        isvalide = false;
    }else{
        document.getElementById("adress").style.borderColor = "gred";

    }
    if (form.adress.value.length <5) {
        document.getElementById("adress").style.borderColor = "red";

        isvalide = false;
    }else{
        document.getElementById("adress").style.borderColor = "gred";

    }
    if (!isvalide) {
    e.preventDefault();

        return;
    }

})
