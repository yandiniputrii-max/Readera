document.addEventListener('DOMContentLoaded', function () {
  const burger = document.querySelector('[data-menu-toggle]');
  const menu = document.querySelector('[data-menu]');

  if (burger && menu) {
    burger.addEventListener('click', () => {
      menu.classList.toggle('open');
      burger.classList.toggle('active');
    });
  }
});

function printPage() {
  window.print();
}
