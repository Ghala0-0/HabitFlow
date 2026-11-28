  <footer class="footer">
    <div class="container">
      © <?php echo date('Y'); ?> HabitFlow · Built by Ghala Bin Salim, Iqra Fatma &amp; Farh Bukhari (CS2111 Final Project)
    </div>
  </footer>
  <script>
    const navToggle = document.getElementById('navToggle');
    const navLinks = document.getElementById('navLinks');
    if (navToggle && navLinks) {
      navToggle.addEventListener('click', () => {
        navLinks.classList.toggle('open');
      });
    }
  </script>
</body>
</html>
