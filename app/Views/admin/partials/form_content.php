<?php
use App\Core\Security;
$csrf = Security::generateCsrfToken();
$isEdit = isset($project) && is_array($project);
$action = $isEdit ? '/admin/projects/edit/' . (int)$project['id'] : '/admin/projects';
$title = $isEdit ? 'Edit Project' : 'New Project';
$techStackVal = '';
if (!empty($project['tech_stack'] ?? '')) { $techStackVal = (string)$project['tech_stack']; }
?>
<div class="mb-6 flex items-center justify-between">
  <h1 class="text-2xl font-semibold text-slate-100"><?= Security::e($title) ?></h1>
  <a href="/admin/projects" class="inline-flex items-center gap-2 rounded-md border border-slate-700 px-3 py-1.5 text-sm text-slate-200 hover:bg-slate-800">
    <i class="ph-thin ph-arrow-left"></i> Back
  </a>
</div>

<form method="post" action="<?= Security::e($action) ?>" enctype="multipart/form-data" class="grid grid-cols-1 gap-6 lg:grid-cols-3">
  <input type="hidden" name="csrf" value="<?= Security::e($csrf) ?>">

  <div class="lg:col-span-2 space-y-6">
    <div class="rounded-lg border border-slate-700 bg-slate-800 p-4">
      <label for="title" class="mb-1 block text-sm text-slate-300">Title</label>
      <input id="title" name="title" type="text" required value="<?= Security::e($project['title'] ?? '') ?>" class="w-full rounded-md border border-slate-700 bg-slate-900 px-3 py-2 text-slate-100 placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-indigo-600"/>
    </div>

    <div class="rounded-lg border border-slate-700 bg-slate-800 p-4">
      <label for="slug" class="mb-1 block text-sm text-slate-300">Slug</label>
      <input id="slug" name="slug" type="text" value="<?= Security::e($project['slug'] ?? '') ?>" class="w-full rounded-md border border-slate-700 bg-slate-900 px-3 py-2 text-slate-100 placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-indigo-600"/>
      <p class="mt-1 text-xs text-slate-400">Auto-generated from title. You can customize.</p>
    </div>

    <div class="rounded-lg border border-slate-700 bg-slate-800 p-4">
      <label for="description" class="mb-1 block text-sm text-slate-300">Description</label>
      <textarea id="description" name="description" rows="6" required class="w-full rounded-md border border-slate-700 bg-slate-900 px-3 py-2 text-slate-100 placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-indigo-600"><?= Security::e($project['description'] ?? '') ?></textarea>
    </div>

    <div class="rounded-lg border border-slate-700 bg-slate-800 p-4">
      <label class="mb-2 block text-sm text-slate-300">Tech Stack</label>
      <div id="tags" class="flex flex-wrap gap-2"></div>
      <input id="tags-input" type="text" placeholder="Type and press Enter" class="mt-2 w-full rounded-md border border-slate-700 bg-slate-900 px-3 py-2 text-slate-100 placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-indigo-600"/>
      <input type="hidden" name="tech_stack" id="tech_stack" value="<?= Security::e($techStackVal) ?>">
      <p class="mt-1 text-xs text-slate-400">Example: PHP, MySQL, Tailwind, Alpine.js</p>
    </div>
  </div>

  <div class="space-y-6">
    <div class="rounded-lg border border-slate-700 bg-slate-800 p-4">
      <label class="mb-2 block text-sm text-slate-300">Image</label>
      <?php if (!empty($project['image'])): ?>
        <img src="<?= Security::e($project['image']) ?>" alt="" class="mb-3 aspect-video w-full rounded object-cover ring-1 ring-slate-700"/>
      <?php endif; ?>
      <label for="image" id="dropzone" class="flex aspect-video w-full cursor-pointer items-center justify-center rounded border-2 border-dashed border-slate-600 bg-slate-900 text-slate-400 hover:border-slate-500">
        <div class="text-center">
          <i class="ph-thin ph-upload text-2xl"></i>
          <p class="mt-1 text-sm">Drag & drop or click to upload</p>
        </div>
        <input id="image" name="image" type="file" accept="image/*" class="hidden" />
      </label>
    </div>

    <div class="flex justify-end gap-2">
      <a href="/admin/projects" class="inline-flex items-center gap-2 rounded-md border border-slate-700 px-4 py-2 text-sm text-slate-200 hover:bg-slate-800">
        Cancel
      </a>
      <button type="submit" class="inline-flex items-center gap-2 rounded-md bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-500">
        <i class="ph-thin ph-floppy-disk"></i> Save
      </button>
    </div>
  </div>
</form>

<script>
// Slug auto-generate
const titleEl = document.getElementById('title');
const slugEl = document.getElementById('slug');
function slugify(str){return str.toString().toLowerCase().normalize('NFD').replace(/\p{Diacritic}/gu,'').replace(/[^a-z0-9]+/g,'-').replace(/^-+|-+$/g,'').replace(/--+/g,'-')}
titleEl?.addEventListener('input',()=>{ if(!slugEl.dataset.touched){ slugEl.value = slugify(titleEl.value); }});
slugEl?.addEventListener('input',()=>{ slugEl.dataset.touched = '1'; });

// Tags input
(function(){
  const container = document.getElementById('tags');
  const input = document.getElementById('tags-input');
  const hidden = document.getElementById('tech_stack');
  let tags = (hidden.value || '').split(',').map(t=>t.trim()).filter(Boolean);
  function render(){
    container.innerHTML='';
    tags.forEach((t,i)=>{
      const el = document.createElement('span');
      el.className='inline-flex items-center gap-1 rounded bg-slate-700 px-2 py-1 text-xs text-slate-100';
      el.innerHTML = `<i class="ph-thin ph-hash"></i> ${t} <button type="button" data-i="${i}" class="ml-1 text-slate-300 hover:text-white"><i class="ph-thin ph-x"></i></button>`;
      container.appendChild(el);
    });
    hidden.value = tags.join(',');
  }
  input.addEventListener('keydown', (e)=>{
    if(e.key==='Enter'){
      e.preventDefault();
      const v = input.value.trim();
      if(v && !tags.includes(v)) tags.push(v);
      input.value='';
      render();
    }
    if(e.key==='Backspace' && !input.value && tags.length){ tags.pop(); render(); }
  });
  container.addEventListener('click', (e)=>{
    const b = e.target.closest('button');
    if(!b) return; const i = +b.dataset.i; tags.splice(i,1); render();
  });
  render();
})();

// Drag and drop
(function(){
  const dz = document.getElementById('dropzone');
  const input = document.getElementById('image');
  ;['dragenter','dragover'].forEach(ev=>dz.addEventListener(ev,(e)=>{e.preventDefault(); dz.classList.add('border-indigo-500','bg-slate-800');}))
  ;['dragleave','drop'].forEach(ev=>dz.addEventListener(ev,(e)=>{e.preventDefault(); dz.classList.remove('border-indigo-500','bg-slate-800');}))
  dz.addEventListener('drop',(e)=>{ const files = e.dataTransfer.files; if(files && files[0]){ input.files = files; }});
})();
</script>
