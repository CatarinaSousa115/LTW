<?php
/**
 * sessionCard.php - Reusable component for displaying session cards
 * 
 * @param array $sessions Array of session data
 */
function renderSessionCards($sessions) {
    foreach ($sessions as $session) {
        echo '<div class="session-card">
            <div class="session-image-container">
                <img src="'.($session['photo'] ? '/public/images/sessions/'.htmlspecialchars($session['photo']) : '/public/images/sessions/default.jpg').'" alt="Session" class="session-image" />
            </div>
            <div class="session-content">
                <h3>'.htmlspecialchars($session['title']).'</h3>
                <div class="session-meta">
                    <div class="meta-item">
                        <span class="meta-label">Date:</span>
                        <span class="meta-value">'.date('M j, Y', strtotime($session['start_time'])).'</span>
                    </div>
                    <div class="meta-item">
                        <span class="meta-label">Time:</span>
                        <span class="meta-value">'.date('g:i A', strtotime($session['start_time'])).' - '.date('g:i A', strtotime($session['end_time'])).'</span>
                    </div>
                    <div class="meta-item">
                        <span class="meta-label">Price:</span>
                        <span class="meta-value">€'.number_format($session['price'], 2).'</span>
                    </div>
                </div>
                <a href="sessionDetails.php?id='.$session['id'].'" class="view-button">View Details</a>
            </div>
        </div>';
    }
}
?>