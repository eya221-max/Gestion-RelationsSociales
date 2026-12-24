<?php include_once("../Vue/main.php"); ?>
<?php $notifications = $notifications ?? []; ?>

<div class="notifications-container">
    <div class="notifications-header">
        <h2>🔔 Mes Notifications (<?php echo count($notifications); ?>)</h2>
        
        <?php if (count($notifications) > 0){ ?>
            <a href="../Controlleur/controleurNotifications.php?action=markAllRead" class="btn btn-primary">
                ✅ Tout marquer comme lu
            </a>
        <?php } ?>
    </div>

    <?php if (count($notifications) > 0){ ?>
        <div class="notifications-list">
            <?php foreach ($notifications as $n){ ?>
                <div class="notification-item <?php echo $n['is_read'] ? 'lue' : 'non-lue'; ?>">
                    <div class="notification-icon">
                        <?php
                        switch ($n['type']) {
                            case 'demandeAmitié':
                                echo "👥";
                                break;
                            case 'demandeAcceptée':
                                echo "✅";
                                break;
                            case 'demandeRefusée':
                                echo "❌";
                                break;
                            default:
                                echo "🔔";
                        }
                        ?>
                    </div>    
                    <div class="notification-content">
                        <p class="notification-message">
                            <?php
                            switch ($n['type']) {
                                case 'demandeAmitié':
                                    echo "📨 " . htmlspecialchars($n['demandeur_nom'] ?? 'Quelqu\un') . " vous a envoyé une demande d'amitié";
                                    break;
                                case 'demandeAcceptée':
                                    echo "✅ " . htmlspecialchars($n['recepteur_nom'] ?? 'Quelqu\un') . " a accepté votre demande d'amitié";
                                    break;
                                case 'demandeRefusée':
                                    echo "❌ " . htmlspecialchars($n['recepteur_nom'] ?? 'Quelqu\un') . " a refusé votre demande d'amitié";
                                    break;
                                default:
                                    echo "Notification";
                            }
                            ?>
                        </p>
                        <small class="notification-date">
                            <?php echo date('d/m/Y H:i', strtotime($n['dateCreation'])); ?>
                        </small>
                    </div>
                    
                    <div class="notification-actions">
                        <?php if (!$n['is_read']){ ?>
                            <a href="../Controlleur/controleurNotifications.php?action=markRead&id=<?php echo $n['id']; ?>" 
                               class="btn-small btn-mark-read">
                                ✓ Marquer comme lu
                            </a>
                        <?php }else{ ?>
                            <span class="badge-read">✔ Lu</span>
                        <?php } ?>
                    </div>
                </div>
            <?php } ?>
        </div>
    <?php }else{ ?>
        <div class="empty-notifications">
            <div class="empty-icon">📭</div>
            <p>Aucune notification pour le moment</p>
            <small>Les notifications apparaîtront ici quand vous recevrez des demandes d'amitié</small>
        </div>
    <?php } ?>
</div>
<style>
body {
    font-family: Arial, sans-serif;
    background: #f4f6fb;
}

/* container */
.notifications-container {
    width: 80%;
    margin: 40px auto;
    background: #ffffff;
    padding: 25px;
    border-radius: 15px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.08);
}

/* header */
.notifications-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
}

.notifications-header h2 {
    color: #2c3e50;
}

/* button */
.btn {
    padding: 8px 12px;
    border-radius: 8px;
    text-decoration: none;
    font-weight: bold;
    font-size: 14px;
}

.btn-primary {
    background: #4a90e2;
    color: white;
    transition: 0.3s;
}

.btn-primary:hover {
    background: #357bd8;
}

/* list */
.notifications-list {
    display: flex;
    flex-direction: column;
    gap: 12px;
}

/* item */
.notification-item {
    display: flex;
    align-items: center;
    gap: 15px;

    padding: 15px;
    border-radius: 12px;

    background: white;
    box-shadow: 0 3px 10px rgba(0,0,0,0.05);
    transition: 0.3s;
}

.notification-item:hover {
    transform: translateY(-2px);
}

/* unread */
.notification-item.non-lue {
    border-left: 5px solid #4a90e2;
    background: #eef5ff;
}

/* read */
.notification-item.lue {
    opacity: 0.7;
}

/* icon */
.notification-icon {
    font-size: 28px;
    width: 50px;
    text-align: center;
}

/* content */
.notification-content {
    flex: 1;
}

.notification-message {
    margin: 0;
    font-size: 14px;
    color: #2c3e50;
}

.notification-date {
    color: #999;
    font-size: 12px;
}

/* actions */
.notification-actions {
    min-width: 120px;
    text-align: right;
}

/* mark read button */
.btn-small {
    padding: 5px 8px;
    font-size: 12px;
    border-radius: 6px;
    text-decoration: none;
    font-weight: bold;
}

.btn-mark-read {
    background: #27ae60;
    color: white;
}

.btn-mark-read:hover {
    background: #1e8449;
}

/* badge */
.badge-read {
    color: #27ae60;
    font-weight: bold;
}

/* empty state */
.empty-notifications {
    text-align: center;
    padding: 50px;
    color: #777;
}

.empty-icon {
    font-size: 50px;
    margin-bottom: 10px;
}
</style>    
