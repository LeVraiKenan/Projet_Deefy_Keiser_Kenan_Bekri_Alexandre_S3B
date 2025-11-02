
window.addEventListener('DOMContentLoaded', () => {
  const video = document.getElementById('intro-video');
  const content = document.querySelector('.content');

  if (sessionStorage.getItem('introPlayed')) {
    video.style.display = 'none';
    content.style.opacity = 1;
    return;
  }

  video.addEventListener('ended', () => {
    video.style.display = 'none';
    content.style.opacity = 1;
    sessionStorage.setItem('introPlayed', 'true');
  });

  setTimeout(() => {
    video.style.display = 'none';
    content.style.opacity = 1;
    sessionStorage.setItem('introPlayed', 'true');
  }, 8000);
});

document.querySelectorAll('a[href^="?action="]').forEach(link => {
  link.addEventListener('click', e => {
    e.preventDefault();
    document.querySelector('.content').style.opacity = 0;
    setTimeout(() => {
      window.location.href = link.href;
    }, 300);
  });
});

window.addEventListener('scroll', () => {
  const header = document.querySelector('header');
  if (window.scrollY > 50) {
    header.classList.add('scrolled');
  } else {
    header.classList.remove('scrolled');
  }
});