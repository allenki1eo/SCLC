    </main>

    <!-- Footer -->
    <footer class="px-4 lg:px-8 py-4 text-center text-xs text-gray-400 border-t bg-white">
        &copy; <?php echo date('Y'); ?> SCLC Admin Panel • ELCT-SELVD
    </footer>
</div>

<script>
// Close sidebar on mobile when clicking outside
document.addEventListener('click', function(e) {
    const sidebar = document.getElementById('sidebar');
    if (window.innerWidth < 1024 && !sidebar.contains(e.target) && !e.target.closest('button')) {
        sidebar.classList.add('-translate-x-full');
    }
});

// Auto-dismiss alerts after 5 seconds
document.querySelectorAll('.alert').forEach(function(el) {
    setTimeout(function() { el.remove(); }, 5000);
});

// Confirm delete
function confirmDelete(message) {
    return confirm(message || 'Are you sure you want to delete this item? This action cannot be undone.');
}
</script>
</body>
</html>
