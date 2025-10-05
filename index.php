<?php
session_start();

include 'includes/db.php';

$user_id = $_SESSION['user_id'] ?? null;
$res = $conn->query("SELECT pictures.*, categories.name AS category FROM pictures JOIN categories ON pictures.category_id = categories.id ORDER BY uploaded_at DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Photo Gallery</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <style>
        .card img { max-height: 400px; object-fit: cover; }
        .comment-box { max-height: 150px; overflow-y: auto; }
        .card{
            border:solid 5px white-gray;
            
            border-radius: 10px;
        }
  
.card-img-top {
  height: 200px;            /* Set your desired height */
  object-fit: cover;        /* This keeps the image cropped without distortion */
  width: 100%;              /* Ensure full card width */
}
    </style>
</head>
<body>
<div class="container py-5">
    <h1 class="text-center mb-4">Photo Gallery</h1>
    <input type="text" id="search" class="form-control mb-4" placeholder="Search by category or text...">
    <div class="row" id="gallery">
        <?php while ($row = $res->fetch_assoc()): ?>
            <div class="col-md-4 mb-4">
                <div class="card">
                             <img src="uploads/<?= $row['image_path']; ?>" 
                            class="card-img-top img-clickable" 
                         alt="Image"
                            style="cursor:pointer;"
                          data-bs-toggle="modal" 
                         data-bs-target="#imageModal" 
                            data-bs-img="uploads/<?= $row['image_path']; ?>">
                    <div class="card-body">
                        <h5 class="card-title"><?= htmlspecialchars($row['category']); ?></h5>


                            <?php
                         $fullText = htmlspecialchars($row['image_text']);
                          $maxLength = 200;

               echo '<p class="card-text image-text" data-full="' . $fullText . '">';

             if (strlen($fullText) > $maxLength) {
               $shortText = substr($fullText, 0, $maxLength) . '...';
            echo '<span class="text-body">' . $shortText . '</span> ';
               echo '<button class="btn btn-link p-0 see-more-text" style="font-size: 0.85em;">See more</button>';
                } else {
                  echo '<span class="text-body">' . $fullText . '</span>';
                     }

echo '</p>';
?>



                        <!-- Like button -->
                        <form class="like-form mb-2" method="post" action="like.php">
                            <input type="hidden" name="picture_id" value="<?= $row['id'] ?>">
                            <button type="submit" class="btn btn-sm btn-outline-danger">❤️ Like</button>
                            <span class="like-count text-muted ms-2">
                                <?php
                                $likeQ = $conn->query("SELECT COUNT(*) AS total FROM likes WHERE picture_id = {$row['id']}");
                                echo $likeQ->fetch_assoc()['total'] . " likes";
                                ?>
                            </span>
                        </form>

                        <!-- Share button -->
                          <div class="d-flex justify-content-end mt-auto">
                          <button class="btn btn-sm btn-outline-primary mb-2" style="margin-top: -10px;"
                           onclick="copyLink('<?= $_SERVER['REQUEST_SCHEME'] . '://' . $_SERVER['HTTP_HOST'] . '/uploads/' . basename($row['image_path']) ?>')">
                          🔗 Share</button>
</div>
                        <!-- Comments -->
                        <form class="comment-form mb-2" method="post" action="comment.php">
                            <input type="hidden" name="picture_id" value="<?= $row['id'] ?>">
                            <div class="input-group input-group-sm">
                                <input type="text" name="comment_text" class="form-control" placeholder="Write a comment..." required>
                                <button class="btn btn-success" type="submit" >Comment</button>
                            </div>
                        </form>
                        <div class="comment-box">
                            <?php
                       $cRes = $conn->query("SELECT c.comment_text, c.created_at, u.username FROM comments c 
                      JOIN usersaccounts u ON c.user_id = u.id 
                      WHERE picture_id = {$row['id']} ORDER BY c.created_at DESC");
                               while ($cRow = $cRes->fetch_assoc()):
                         ?>
                  <!-- INSERT THE COMMENT DISPLAY HERE -->
                                                  <?php
$fullComment = htmlspecialchars($cRow['comment_text']);
$maxLength = 100;

echo '<p class="mb-1 comment-text" data-full="' . $fullComment . '">';
echo '<strong>' . htmlspecialchars($cRow['username']) . ':</strong> ';


if (strlen($fullComment) > $maxLength) {
    $shortComment = substr($fullComment, 0, $maxLength) . '...';
    echo '<span class="comment-body">' . $shortComment . '</span> ';
    echo '<button class="btn btn-link p-0 see-more" style="font-size: 0.85em;">See more</button>';
} else {
    echo '<span class="comment-body">' . $fullComment . '</span>';
}

echo '<br><small class="text-muted">' . date("d M Y, h:i A", strtotime($cRow['created_at'])) . '</small>';
echo '</p>';
?>
                   
                               <?php endwhile; ?>

                        </div>
                    </div>
                </div>
            </div>
        <?php endwhile; ?>
    </div>
</div>

<!-- Image Modal -->
<div class="modal fade" id="imageModal" tabindex="-1" aria-labelledby="imageModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg"> 
    <div class="modal-content bg-transparent border-0">
      <div class="modal-body p-0">
        <img src="" id="modalImage" class="img-fluid rounded" alt="Enlarged Image">
      </div>
      <button type="button" class="btn-close position-absolute top-0 end-0 m-3" data-bs-dismiss="modal" aria-label="Close"></button>
    </div>
  </div>
</div>
<script>
document.querySelectorAll('.img-clickable').forEach(img => {
  img.addEventListener('click', function() {
    const src = this.getAttribute('data-bs-img');
    document.getElementById('modalImage').src = src;
  });
});
</script>


<!-- Search -->
<script>
document.getElementById("search").addEventListener("input", function () {
    let value = this.value.toLowerCase();
    document.querySelectorAll("#gallery .card").forEach(card => {
        let text = card.textContent.toLowerCase();
        card.parentElement.style.display = text.includes(value) ? "block" : "none";
    });
});
</script>

<!-- Copy link -->
<script>
function copyLink(link) {
    navigator.clipboard.writeText(link).then(() => {
        alert("Link copied to clipboard!");
    });
}
</script>

<!-- AJAX for like and comment -->
<script>
document.querySelectorAll('.like-form').forEach(form => {
    form.addEventListener('submit', async function(e) {
        e.preventDefault();
        const res = await fetch(this.action, {
            method: 'POST',
            body: new FormData(this)
        });
        const data = await res.text();
        this.querySelector('.like-count').textContent = data;
    });
});

document.querySelectorAll('.comment-form').forEach(form => {
    form.addEventListener('submit', async function(e) {
        e.preventDefault();
        const res = await fetch(this.action, {
            method: 'POST',
            body: new FormData(this)
        });
        const commentsBox = this.nextElementSibling;
        commentsBox.innerHTML = await res.text();
        this.reset();
    });
});
</script>
<!------script for see more functionality in comments-->
<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.see-more').forEach(button => {
        button.addEventListener('click', function () {
            const commentText = this.closest('.comment-text');
            const full = commentText.getAttribute('data-full');
            const bodySpan = commentText.querySelector('.comment-body');

            if (this.innerText === 'See more') {
                bodySpan.innerText = full;
                this.innerText = 'See less';
            } else {
                bodySpan.innerText = full.substring(0, 100) + '...';
                this.innerText = 'See more';
            }
        });
    });
});
</script>



<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.see-more-text').forEach(button => {
        button.addEventListener('click', function () {
            const container = this.closest('.image-text');
            const fullText = container.getAttribute('data-full');
            const textSpan = container.querySelector('.text-body');

            if (this.innerText === 'See more') {
                textSpan.innerText = fullText;
                this.innerText = 'See less';
            } else {
                textSpan.innerText = fullText.substring(0, 100) + '...';
                this.innerText = 'See more';
            }
        });
    });
});
</script>

<!-- Username Modal -->
<div class="modal fade" id="usernameModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <form class="modal-content" id="usernameForm">
      <div class="modal-header">
        <h5 class="modal-title">Before like or comment I want to know your name :)
      </div>
      <div class="modal-body">
        <input type="text" class="form-control" id="usernameInput" placeholder="Enter your name" required>
      </div>
      <div class="modal-footer">
        <button type="submit" class="btn btn-primary">Continue</button>
      </div>
    </form>
  </div>
</div>


<script>
let pendingAction = null;
let pendingForm = null;

document.querySelectorAll('.like-form, .comment-form').forEach(form => {
    form.addEventListener('submit', async function (e) {
        e.preventDefault();
        const res = await fetch(this.action, {
            method: 'POST',
            body: new FormData(this)
        });

        const text = await res.text();

        if (text.trim() === "LOGIN_REQUIRED") {
            pendingForm = this;
            pendingAction = this.classList.contains('like-form') ? 'like' : 'comment';
            const usernameModal = new bootstrap.Modal(document.getElementById('usernameModal'));
            usernameModal.show();
        } else {
            if (this.classList.contains('like-form')) {
                this.querySelector('.like-count').textContent = text;
            } else {
                this.nextElementSibling.innerHTML = text;
                this.reset();
            }
        }
    });
});

document.getElementById('usernameForm').addEventListener('submit', async function (e) {
    e.preventDefault();
    const username = document.getElementById('usernameInput').value.trim();
    if (!username) return;

    const res = await fetch('register_user.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: `username=${encodeURIComponent(username)}`
    });

    const result = await res.text();

    if (result === 'OK' && pendingForm) {
        // Hide modal
        bootstrap.Modal.getInstance(document.getElementById('usernameModal')).hide();

        // Re-trigger like or comment
        const formEvent = new Event('submit', { cancelable: true });
        pendingForm.dispatchEvent(formEvent);
    } else {
        alert("Could not register user. Try again.");
    }
});
</script>

</body>
</html>
