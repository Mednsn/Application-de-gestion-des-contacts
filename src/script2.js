
document.forms['contacts'].addEventListener("submit",(event)=>{
   console.log("raning yess");
   
    let form=event.target;
    let isvalide=true;
    if(form.contactname.value.length<3){
        document.getElementById("contactname").style.borderColor="red";
        isvalide=false;
    }
     if(form.email.value.length<10){
        document.getElementById("email").style.borderColor="red";
        isvalide=false;
    }
    const phoneRegex = /^[0-9+\-\(\)]*$/;
    if (phoneRegex.test(form.telephone.value)){
        document.getElementById("talaphone").style.borderColor="red";

        isvalide=false;
    }
    if(form.adress.value.length>255){
        document.getElementById("adress").style.borderColor="red";

        isvalide=false;
    }  
   if(!isvalide){
    event.preventDefault();
    return;
   }
    
})
