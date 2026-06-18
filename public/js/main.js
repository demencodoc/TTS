document.addEventListener('DOMContentLoaded', function () {
    const postForm = document.getElementById('postForm');

    const deleteButtons = document.querySelectorAll('.btn-delete');
    deleteButtons.forEach(button => {
        button.addEventListener('click', function (event) {
            if (!confirm('Bạn có chắc chắn muốn xóa bài viết này không?')) {
                event.preventDefault();
            }
        });
    });

    if (postForm) {
        postForm.addEventListener('submit', function (event) {
            if (postForm.dataset.confirmed === 'true') {
                return;
            }

            event.preventDefault();
            event.stopImmediatePropagation();

            const titleInput = postForm.querySelector('input[name="title"]');
            const titleValue = titleInput ? titleInput.value.trim() : '';
            const postId = postForm.dataset.id || 0;

            if (!titleValue) return;

            const formData = new FormData();
            formData.append('title', titleValue);
            formData.append('id', postId);

            fetch('/index.php?route=admin/posts/check-title', {
                method: 'POST',
                body: formData
            })
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Server trả về lỗi HTTP: ' + response.status);
                    }
                    return response.text();
                })
                .then(text => {
                    try {
                        const data = JSON.parse(text);

                        if (data.duplicate) {
                            const confirmPost = confirm('Tiêu đề này đã tồn tại! Bạn vẫn muốn đăng chứ?');
                            if (confirmPost) {
                                postForm.dataset.confirmed = 'true';
                                postForm.submit();
                            }
                        } else {
                            postForm.dataset.confirmed = 'true';
                            postForm.submit();
                        }
                    } catch (e) {
                        console.error("Lỗi parse JSON:", text);
                        alert("Lỗi dữ liệu từ Server.");
                    }
                })
                .catch(error => {
                    console.error('Lỗi kết nối:', error);
                    alert('Hệ thống đã chặn đăng bài để đảm bảo an toàn!');
                });
        });
    }
});