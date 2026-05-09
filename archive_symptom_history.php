    <?php
session_start();
require 'db_connect.php';

if(!isset($_SESSION['user_id'])) exit('Not logged in');
if(!isset($_POST['id'])) exit('No ID');

$id = intval($_POST['id']);
$user_id = $_SESSION['user_id'];

// Move to archive table
$conn->begin_transaction();
try{
    // Copy to archive
    $copy = $conn->prepare("INSERT INTO symptom_history_archive (user_id, symptoms, conditions, created_at)
                            SELECT user_id, symptoms, conditions, created_at FROM symptom_history WHERE id=? AND user_id=?");
    $copy->bind_param("ii",$id,$user_id);
    $copy->execute();

    // Delete from main
    $del = $conn->prepare("DELETE FROM symptom_history WHERE id=? AND user_id=?");
    $del->bind_param("ii",$id,$user_id);
    $del->execute();

    $conn->commit();
    echo "Archived successfully!";
}catch(Exception $e){
    $conn->rollback();
    echo "Failed to archive.";
}
