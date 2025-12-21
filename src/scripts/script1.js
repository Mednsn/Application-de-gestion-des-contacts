
document.forms['inscription'].addEventListener("submit",(event)=>{
   
    let form=event.target;
    let isvalide=true;
    if(form.username.value.length<3){
        document.getElementById("username").style.borderColor="red";
        isvalide=false;
    }
    if(form.password.value.length<3){
        document.getElementById("password").style.borderColor="red";

        isvalide=false;
    }
    if(form.email.value.length<3){
        document.getElementById("email").style.borderColor="red";

        isvalide=false;
    }
    if(form.confirmPsswd.value!=form.password.value){
                document.getElementById("confirmPsswd").style.borderColor="red";

        isvalide=false;
    }    
   if(!isvalide){
    event.preventDefault();
    return;
   }
    
})
