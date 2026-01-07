let time = 10;
let timer = setInterval(() => {
  time--;
  if(time <= 0){
    document.forms[0].submit();
  }
}, 1000);
