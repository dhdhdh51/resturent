    </div><!-- /.content -->
  </div><!-- /.main -->
</div><!-- /.admin -->
<script>
(function(){
  var btn=document.getElementById('menuBtn'),sb=document.getElementById('sidebar'),bd=document.getElementById('sbBackdrop');
  function toggle(){var o=sb.classList.toggle('open');if(bd)bd.classList.toggle('show',o);}
  if(btn)btn.addEventListener('click',toggle);
  if(bd)bd.addEventListener('click',toggle);

  // image preview on file inputs
  document.querySelectorAll('input[type=file][data-preview]').forEach(function(inp){
    inp.addEventListener('change',function(){
      var t=document.querySelector(inp.getAttribute('data-preview'));
      if(t&&inp.files&&inp.files[0]){t.innerHTML='';var img=document.createElement('img');img.src=URL.createObjectURL(inp.files[0]);t.appendChild(img);}
    });
  });

  // confirm delete
  document.querySelectorAll('[data-confirm]').forEach(function(el){
    el.addEventListener('click',function(e){
      if(!confirm(el.getAttribute('data-confirm')||'Are you sure?'))e.preventDefault();
    });
  });

  // auto-slug from a title field
  document.querySelectorAll('[data-slug-source]').forEach(function(src){
    var target=document.querySelector(src.getAttribute('data-slug-source'));
    if(!target)return;
    src.addEventListener('input',function(){
      if(target.dataset.touched)return;
      target.value=src.value.toLowerCase().replace(/[^a-z0-9]+/g,'-').replace(/^-+|-+$/g,'');
    });
    target.addEventListener('input',function(){target.dataset.touched='1';});
  });
})();
</script>
</body>
</html>
