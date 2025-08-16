document.addEventListener('DOMContentLoaded', function() {
    // Plan selection handling
    document.querySelectorAll('.cta-button').forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            const tier = this.dataset.tier;
            showPlanModal(tier);
        });
    });

    // Notification system
    function showPlanModal(tier) {
        // Implement modal display logic
    }

    // Initialize Bootstrap components
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
});