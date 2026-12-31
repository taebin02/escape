function toggleHint(){
    let hint = document.getElementById('hint-box');

    if(hint.style.display == 'block'){
        hint.style.display = 'none';      
    }else{
        hint.style.display = 'block';    
    }
}