<script>
    function openModal(modalId) {
        document.getElementById(modalId).classList.remove('hidden');
        document.getElementById(modalId).classList.add('flex');
    }

    function closeModal(modalId) {
        document.getElementById(modalId).classList.remove('flex');
        document.getElementById(modalId).classList.add('hidden');
    }

    function setupModalBackdropClose(modalId) {
        document.addEventListener('click', function(e) {
            if (e.target === document.getElementById(modalId)) {
                closeModal(modalId);
            }
        });
    }
</script>
