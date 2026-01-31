if(Notification.permission!=='granted'){
 Notification.requestPermission();
}
setInterval(()=>{
 fetch('check.php').then(r=>r.text()).then(t=>{
  if(t==='1'){
   new Notification('Falcons Match Started!');
  }
 });
},60000);