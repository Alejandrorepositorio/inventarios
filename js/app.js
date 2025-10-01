document.addEventListener("DOMContentLoaded", () => {
  const modal = document.getElementById('modal');
  const form = document.getElementById('formProducto');

  // Botón para agregar producto
  document.getElementById('btnAdd').onclick = () => {
    form.reset();
    form.id.value = ""; // limpiar id → será un INSERT
    document.getElementById("modalTitle").textContent = "Nuevo Producto";
    modal.classList.remove('hidden');
  };

  // Botón cancelar modal
  document.getElementById('btnCancel').onclick = () => modal.classList.add('hidden');

  // Guardar producto (nuevo o editado)
  form.onsubmit = async e => {
    e.preventDefault();
    const data = new FormData(form);
    await fetch('api/productos.php', { method: 'POST', body: data });
    location.reload(); // refrescar tabla
  };

  // Manejo de clicks en la tabla
  document.addEventListener('click', async e => {
    // Eliminar producto
    if (e.target.closest('.delete')) {
      const id = e.target.closest('tr').dataset.id;
      await fetch('api/productos.php', {
        method: 'DELETE',
        body: new URLSearchParams({ id })
      });
      location.reload();
    }

    // Editar producto
    if (e.target.closest('.edit')) {
      const row = e.target.closest('tr');
      const id = row.dataset.id;

      // Rellenar formulario con valores de la fila
      form.id.value = id;
      form.codigo.value = row.children[0].textContent.trim();
      form.nombre.value = row.children[1].textContent.trim();

      const categoriaTexto = row.children[2].textContent.trim();
      const option = [...form.categoria_id.options].find(opt => opt.text === categoriaTexto);
      if (option) {
        form.categoria_id.value = option.value;
      }

      form.precio.value = row.children[3].textContent.replace('$','').trim();
      form.stock.value = row.children[4].textContent.trim();

      // Cambiar título del modal a "Editar"
      document.getElementById("modalTitle").textContent = "Editar Producto";
      modal.classList.remove('hidden');
    }
  });
});