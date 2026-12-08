if ('serviceWorker' in navigator) navigator.serviceWorker.register('/sw.js').catch(()=>{});
window.addEventListener('pageshow',e=>{if(e.persisted) location.replace('/track')});

// Progressive enhancement: the complete form still works without JavaScript.
// Sensitive input stays only in the current document, never in browser storage.
const reportForm=document.getElementById('report-form');
if(reportForm){
 const steps=[...reportForm.querySelectorAll('[data-step]')];
 const nav=document.querySelector('[data-wizard-nav]');
 const next=reportForm.querySelector('[data-next]');
 const previous=reportForm.querySelector('[data-previous]');
 const send=reportForm.querySelector('[data-send]');
 let current=0,submitting=false;
 reportForm.noValidate=true;
 nav.hidden=false;
 const fields={category:'Jenis kejadian',area:'Area kejadian',narrative:'Cerita kejadian',subject_name:'Nama / inisial terlapor',unit:'Unit atau jabatan',contact:'Kontak Anda'};
 function review(){
  const list=document.getElementById('report-review');list.replaceChildren();
  Object.entries(fields).forEach(([name,label])=>{
   const term=document.createElement('dt'),value=document.createElement('dd');
   term.textContent=label;value.textContent=reportForm.elements[name].value.trim()||'Tidak diisi';
   list.append(term,value);
  });
 }
 function show(index,focus=true){
  current=index;steps.forEach((step,i)=>step.hidden=i!==index);
  [...nav.children].forEach((item,i)=>{if(i===index)item.setAttribute('aria-current','step');else item.removeAttribute('aria-current')});
  previous.hidden=index===0;next.hidden=index===2;send.hidden=index!==2;
  if(index===2)review();
  if(focus)steps[index].querySelector('legend,h2').focus();
 }
 function validate(index){
  for(const field of steps[index].querySelectorAll('input,select,textarea')){
   if(field.name==='narrative')field.setCustomValidity(field.value.trim().length<20?'Ceritakan kejadian setidaknya 20 karakter.':'');
   if(!field.checkValidity()){show(index,false);field.reportValidity();return false;}
  }return true;
 }
 next.addEventListener('click',()=>{if(validate(current))show(current+1)});
 previous.addEventListener('click',()=>show(current-1));
 reportForm.addEventListener('input',e=>{if(e.target.name==='narrative')e.target.setCustomValidity('')});
 reportForm.addEventListener('submit',e=>{
  if(submitting){e.preventDefault();return}
  if(current<2){e.preventDefault();if(validate(current))show(current+1);return}
  if(!validate(0)||!validate(1)){e.preventDefault();return}
  submitting=true;send.disabled=true;send.textContent='Mengirim laporan…';
 });
 show(0,false);
}
const confirmSaved=document.querySelector('[data-saved-confirm]');
if(confirmSaved){
 confirmSaved.hidden=false;
 const link=document.getElementById('open-case'),checkbox=document.getElementById('saved-access');
 const update=()=>link.setAttribute('aria-disabled',String(!checkbox.checked));
 update();checkbox.addEventListener('change',update);
 link.addEventListener('click',e=>{if(!checkbox.checked){e.preventDefault();checkbox.focus();checkbox.setCustomValidity('Konfirmasi bahwa kedua kunci akses sudah disimpan.');checkbox.reportValidity()}});
 checkbox.addEventListener('change',()=>checkbox.setCustomValidity(''));
}
document.querySelectorAll('[data-toggle-password]').forEach(button=>{
 button.hidden=false;button.addEventListener('click',()=>{
  const field=document.getElementById(button.dataset.togglePassword),visible=field.type==='password';
  field.type=visible?'text':'password';button.setAttribute('aria-pressed',String(visible));button.textContent=visible?'Sembunyikan frasa akses':'Tampilkan frasa akses';
 });
});
const statusSelect=document.querySelector('[data-transition-status]');
if(statusSelect){
 const reason=document.getElementById('transition-reason'),hint=document.getElementById('reason-hint');
 const update=()=>{reason.required=['waiting','resolved','closed'].includes(statusSelect.value);hint.textContent=reason.required?'Wajib: jelaskan alasan perubahan status. Jika menunggu pelapor, sampaikan pertanyaan melalui pesan kasus.':'Opsional: tuliskan catatan pemeriksaan atau tindak lanjut.'};
 statusSelect.addEventListener('change',update);update();
}
