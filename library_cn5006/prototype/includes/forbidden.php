<?php
// Εργασία CN5006 Μαρία Ιουλία Γουναρίδη/ΑΜ:3238617
/**
 * Προβολή μηνύματος απαγόρευσης πρόσβασης (HTTP 403 - Forbidden Action)
 *
 * @package Library_CN5006
 */
?>
<div class="row justify-content-center my-4">
    <div class="col-12 col-md-8 col-lg-6">
        <div class="card lib-card text-center">
            <div class="card-body p-4 p-md-5">
                <span class="badge bg-danger mb-3">HTTP 403</span>
                <h1 class="h3 fw-bold text-danger mb-3">Forbidden Action</h1>
                <p class="text-muted mb-4">
                    Δεν έχετε δικαίωμα πρόσβασης σε αυτή τη σελίδα με τον τρέχοντα ρόλο χρήστη.
                </p>
                <a href="dashboard.php" class="btn btn-primary px-4">Επιστροφή στο Dashboard</a>
            </div>
        </div>
    </div>
</div>