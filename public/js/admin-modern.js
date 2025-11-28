
  const tbody = document.querySelector('#postsTable tbody');
  const countEl = document.getElementById('count');
  const qInput = document.getElementById('q');
  const statusFilter = document.getElementById('statusFilter');
  const catFilter = document.getElementById('catFilter');
  const sortBy = document.getElementById('sortBy');


    if(sortBy.value === 'new') list = list.slice().reverse();

    tbody.innerHTML = '';
    for(const p of list){
      const tr = document.createElement('tr');
      tr.innerHTML = `
        <td>
          <div class="row-title">${escapeHtml(p.title)}</div>
          <div class="meta">ID: ${p.id}</div>
        </td>
        <td>${escapeHtml(p.author)}</td>
        <td>${capitalize(p.category)}</td>
        <td><span class="status ${p.status}">${capitalize(p.status)}</span></td>
        <td class="actions">
          <button class="edit" data-id="${p.id}">Sửa</button>
          <button class="delete" data-id="${p.id}">Xóa</button>
        </td>
      `;
      tbody.appendChild(tr);
    }
    countEl.textContent = list.length;
    bindActionButtons();
  

 



 

  
  // New post
  document.getElementById('newPostBtn').onclick = ()=>{
    document.getElementById('title').value = '';
    document.getElementById('author').value = '';
    document.getElementById('excerpt').value = '';
    document.getElementById('category').value = 'tech';
    openModal();
    document.getElementById('publish').onclick = ()=>createPost('published');
    document.getElementById('saveDraft').onclick = ()=>createPost('draft');
  }

  

  // modal controls
  function openModal(){document.getElementById('modal').style.display='block';document.getElementById('modal').setAttribute('aria-hidden','false');}
  function closeModal(){document.getElementById('modal').style.display='none';document.getElementById('modal').setAttribute('aria-hidden','true');}
  document.getElementById('closeModal').onclick = closeModal;

  // sidebar toggle
  document.getElementById('toggleSidebar').onclick = ()=>{
    const sb = document.getElementById('sidebar');
    sb.classList.toggle('open');
  }

  // search & filters
 

  // export CSV
  document.getElementById('exportBtn').onclick = ()=>{
    const rows = [['id','title','author','category','status'], ...posts.map(p=>[p.id,p.title,p.author,p.category,p.status])];
    const csv = rows.map(r=>r.map(c=>`"${String(c).replace(/"/g,'""')}"`).join(',')).join('\n');
    const blob = new Blob([csv],{type:'text/csv'});
    const url = URL.createObjectURL(blob);
    const a = document.createElement('a'); a.href=url; a.download='posts.csv'; a.click(); URL.revokeObjectURL(url);
  }

  // helpers
  function escapeHtml(str){return String(str).replace(/[&<>"']/g, s=>({ '&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":"&#39;"}[s]));}
  function capitalize(s){return String(s).charAt(0).toUpperCase()+String(s).slice(1)}

  // initial render
  render();