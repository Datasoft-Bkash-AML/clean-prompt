document.addEventListener('DOMContentLoaded', function(){
  // Initialize Splide for hero slider
  try {
    if (window.Splide) {
      var hero = document.getElementById('hero_slider');
      if (hero) {
        new Splide('#hero_slider', {
          type: 'loop',
          perPage: 1,
          gap: '1rem',
          pagination: true,
          arrows: true,
          autoplay: true,
          interval: 4000,
          pauseOnHover: true,
          breakpoints: {
            900: { perPage: 1 }
          }
        }).mount();
      }

      var prod = document.getElementById('product_carousel');
      if (prod) {
        new Splide('#product_carousel', {
          type: 'slide',
          perPage: 3,
          gap: '1rem',
          pagination: false,
          arrows: true,
          breakpoints: {
            1200: { perPage: 2 },
            700: { perPage: 1 }
          }
        }).mount();
      }
    }
  } catch (err) {
    // Splide failed - silently fallback to scroll behavior
    console.warn('Splide init error', err);
  }

  // Accessibility keyboard support fallback for non-Splide containers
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

  // Newsletter stub
  var form = document.getElementById('mc4wp-form-1');
  if(form){
    form.addEventListener('submit', function(e){
      e.preventDefault();
      alert('Thanks! We will send you updates.');
      form.reset();
    });
  }

  // Hover interaction: when hovering a small-card, change hero-left background
  var heroLeft = document.querySelector('.hero-left');
  var smallCards = document.querySelectorAll('.small-card[data-bg]');
  if(heroLeft && smallCards.length){
    var originalBg = heroLeft.style.backgroundImage || '';
    smallCards.forEach(function(card){
      card.addEventListener('pointerenter', function(){
        var img = card.getAttribute('data-bg');
        if(!img) return;
        heroLeft.style.transition = 'background-image 300ms ease, transform 300ms ease';
        // set a temporary overlay background using linear-gradient + url
        heroLeft.style.backgroundImage = "linear-gradient(135deg, rgba(0,0,0,.2), rgba(0,0,0,.1)), url('"+img+"')";
        heroLeft.style.transform = 'scale(1.01)';
      });
      card.addEventListener('pointerleave', function(){
        heroLeft.style.backgroundImage = originalBg;
        heroLeft.style.transform = 'scale(1)';
      });
    });
  }
});
