</div><!-- end content -->
</div><!-- end layout -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.querySelectorAll('.alert').forEach(a=>{
    setTimeout(()=>{ try{bootstrap.Alert.getOrCreateInstance(a).close()}catch(e){} },4500);
});
document.querySelectorAll('[data-confirm]').forEach(b=>{
    b.addEventListener('click',e=>{ if(!confirm(b.dataset.confirm)) e.preventDefault(); });
});
</script>
</body>
</html>
