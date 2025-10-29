const BASE_URL = '../controllers/PostController.php';
let currentPage = 1;

$(document).ready(() => {
  loadPosts();

  $("#savePost").on("click", savePost);
  $('#postModal').on('hidden.bs.modal', resetForm);

  $(document).on("click", ".page-link", function (e) {
    e.preventDefault();
    loadPosts($(this).data("page"));
  });

  $(document).on("click", ".edit-btn", function () {
    const { id, title, content } = $(this).data();
    editPost(id, title, content);
  });

  $(document).on("click", ".delete-btn", function () {
    deletePost($(this).data("id"));
  });
});

function loadPosts(page = 1) {
  $.getJSON(`${BASE_URL}?action=read&page=${page}`, res => {
    renderTable(res.data);
    renderPagination(res.total, res.limit, page);
    currentPage = page;
  });
}

function renderTable(data) {
  const rows = data.map(r => `
    <tr>
      <td>${r.id}</td>
      <td>${escapeHtml(r.title)}</td>
      <td>${escapeHtml(r.content)}</td>
      <td>
        <button class='btn btn-sm btn-warning edit-btn' 
                data-id='${r.id}' data-title='${escapeHtml(r.title)}' 
                data-content='${escapeHtml(r.content)}'>
          <i class='bi bi-pencil'></i> Edit
        </button>
        <button class='btn btn-sm btn-danger delete-btn' data-id='${r.id}'>
          <i class='bi bi-trash'></i> Delete
        </button>
      </td>
    </tr>
  `).join("");

  $("#postTable").html(`
    <table class='table table-bordered table-striped'>
      <thead class='table-dark'>
        <tr><th>ID</th><th>Title</th><th>Content</th><th>Actions</th></tr>
      </thead>
      <tbody>${rows}</tbody>
    </table>
  `);
}

function renderPagination(total, limit, page) {
  const totalPages = Math.ceil(total / limit);
  let html = "";
  for (let i = 1; i <= totalPages; i++) {
    html += `<li class='page-item ${i === page ? "active" : ""}'>
               <a href='#' class='page-link' data-page='${i}'>${i}</a>
             </li>`;
  }
  $("#pagination").html(`<ul class='pagination'>${html}</ul>`);
}

function savePost() {
  const id = $("#postId").val();
  const title = $("#title").val().trim();
  const content = $("#content").val().trim();

  // 🔹 Simple validation
  if (!title) {
    alert("Title cannot be empty.");
    $("#title").focus();
    return;
  }

  if (!content) {
    alert("Content cannot be empty.");
    $("#content").focus();
    return;
  }

  const data = { title, content, ...(id && { id }) };
  const action = id ? "update" : "create";

  $.ajax({
    url: `${BASE_URL}?action=${action}`,
    method: "POST",
    data: JSON.stringify(data),
    contentType: "application/json",
    success: () => {
      $("#postModal").modal("hide");
      loadPosts(currentPage);
    },
    error: (xhr) => {
      console.error(xhr.responseText);
      alert("Failed to save post. Please try again.");
    }
  });
}


function editPost(id, title, content) {
  $("#postId").val(id);
  $("#title").val(title);
  $("#content").val(content);
  new bootstrap.Modal(document.getElementById("postModal")).show();
}

function deletePost(id) {
  if (!confirm("Soft delete this post?")) return;
  $.ajax({
    url: `${BASE_URL}?action=delete`,
    method: "POST",
    data: JSON.stringify({ id }),
    contentType: "application/json",
    success: () => loadPosts(currentPage)
  });
}

function resetForm() {
  $("#postId, #title, #content").val("");
}

function escapeHtml(text) {
  return text?.replace(/[&<>"']/g, m => (
    { "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;", "'": "&#039;" }[m]
  ));
}
