document.addEventListener('DOMContentLoaded', function(){
  function addNav(container){
    if(!container) return;
    container.addEventListener('keydown', function(e){
      if(e.key === 'ArrowRight'){
        container.scrollBy({left: container.clientWidth * 0.6, behavior:'smooth'});
      } else if(e.key === 'ArrowLeft'){
        container.scrollBy({left: -container.clientWidth * 0.6, behavior:'smooth'});
      }
    });
    container.tabIndex = 0;
  }

  addNav(document.querySelector('.splide__list'));
  addNav(document.querySelector('.product-grid'));

  var form = document.getElementById('mc4wp-form-1');
  if(form){
    form.addEventListener('submit', function(e){
      e.preventDefault();
      alert('Thanks! We will send you updates.');
      form.reset();
    });
  }
});
