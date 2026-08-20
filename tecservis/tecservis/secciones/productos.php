<section class="productos" id="productos">
<h2 class="titulo">Catálogo de Componentes</h2>

<div class="contenedor-categorias">
<div class="producto"><img src="imagenes/placadevideo.jpg"><h3>Placas de Video</h3><button onclick="mostrarCatalogo('placas')">Ver más</button></div>
<div class="producto"><img src="imagenes/RAM.jpg"><h3>Memorias RAM</h3><button onclick="mostrarCatalogo('rams')">Ver más</button></div>
<div class="producto"><img src="imagenes/mother.jpg"><h3>Mothers</h3><button onclick="mostrarCatalogo('mothers')">Ver más</button></div>
<div class="producto"><img src="imagenes/Gabinete.png"><h3>Gabinetes</h3><button onclick="mostrarCatalogo('gabinetes')">Ver más</button></div>
</div>

<div id="placas" class="catalogo">
<div class="producto"><img src="imagenes/placas de video/gtx 960.jpg"><h3>GTX 960</h3><p>$120.000</p><button onclick="abrirCompra('GTX 960','$120.000')">Comprar</button></div>
<div class="producto"><img src="imagenes/placas de video/rtx 4060.jpg"><h3>RTX 4060</h3><p>$650.000</p><button onclick="abrirCompra('RTX 4060','$650.000')">Comprar</button></div>
<div class="producto"><img src="imagenes/placas de video/rtx 5060ti.jpg"><h3>RTX 5060 Ti</h3><p>$850.000</p><button onclick="abrirCompra('RTX 5060 Ti','$850.000')">Comprar</button></div>
<div class="producto"><img src="imagenes/placas de video/rx 6400.jpg"><h3>RX 6400</h3><p>$220.000</p><button onclick="abrirCompra('RX 6400','$220.000')">Comprar</button></div>
</div>

<div id="rams" class="catalogo">
<div class="producto"><img src="imagenes/RAM/ddr4 16 gb.jpg"><h3>DDR4 16GB</h3><p>$85.000</p><button onclick="abrirCompra('DDR4 16GB','$85.000')">Comprar</button></div>
<div class="producto"><img src="imagenes/RAM/ram ddr4 4gb.jpg"><h3>DDR4 4GB</h3><p>$25.000</p><button onclick="abrirCompra('DDR4 4GB','$25.000')">Comprar</button></div>
<div class="producto"><img src="imagenes/RAM/ram ddr4 gmog 16gb.webp"><h3>GMOG DDR4 16GB</h3><p>$90.000</p><button onclick="abrirCompra('GMOG DDR4 16GB','$90.000')">Comprar</button></div>
<div class="producto"><img src="imagenes/RAM/RAM ddr5 16 gb.jpg"><h3>DDR5 16GB</h3><p>$120.000</p><button onclick="abrirCompra('DDR5 16GB','$120.000')">Comprar</button></div>
<div class="producto"><img src="imagenes/RAM/ram ddr5 32 gb.jpeg"><h3>DDR5 32GB</h3><p>$220.000</p><button onclick="abrirCompra('DDR5 32GB','$220.000')">Comprar</button></div>
</div>

<div id="mothers" class="catalogo">
<div class="producto"><img src="imagenes/mothers/asus prime b840.jpg"><h3>Asus Prime B840</h3><p>$180.000</p><button onclick="abrirCompra('Asus Prime B840','$180.000')">Comprar</button></div>
<div class="producto"><img src="imagenes/mothers/gigabyte z790d.png"><h3>Gigabyte Z790D</h3><p>$350.000</p><button onclick="abrirCompra('Gigabyte Z790D','$350.000')">Comprar</button></div>
<div class="producto"><img src="imagenes/mothers/gygabyte h610 ddr5.jpg"><h3>Gigabyte H610 DDR5</h3><p>$140.000</p><button onclick="abrirCompra('Gigabyte H610 DDR5','$140.000')">Comprar</button></div>
<div class="producto"><img src="imagenes/mothers/msi pro h610.jpg"><h3>MSI PRO H610</h3><p>$145.000</p><button onclick="abrirCompra('MSI PRO H610','$145.000')">Comprar</button></div>
</div>

<div id="gabinetes" class="catalogo">
<div class="producto"><img src="imagenes/gabinetes/gabinete ecovision.jpg"><h3>Gabinete Ecovision</h3><p>$75.000</p><button onclick="abrirCompra('Gabinete Ecovision','$75.000')">Comprar</button></div>
<div class="producto"><img src="imagenes/gabinetes/gabinete mid tower.webp"><h3>Gabinete Mid Tower</h3><p>$95.000</p><button onclick="abrirCompra('Gabinete Mid Tower','$95.000')">Comprar</button></div>
<div class="producto"><img src="imagenes/gabinetes/gabinete noxi gaming kuma.webp"><h3>Noxi Gaming Kuma</h3><p>$115.000</p><button onclick="abrirCompra('Noxi Gaming Kuma','$115.000')">Comprar</button></div>
</div>

<div id="modalCompra" class="modal-compra" style="display:none;">
<form class="form-compra"
      action="https://formsubmit.co/tecservismdq@gmail.com"
      method="POST">
<input type="hidden" name="_subject" value="Nuevo pedido TecServis">
<input type="hidden" name="_captcha" value="false">
<input type="hidden" name="_template" value="table">

<h2>Finalizar compra</h2>
<p id="detalleProducto"></p>
<input type="hidden" name="producto" id="productoInput">
<input type="hidden" name="precio" id="precioInput">
<input type="text" name="nombre" placeholder="Nombre y apellido" required>
<input type="email" name="email" placeholder="Correo electrónico" required>
<input type="text" name="telefono" placeholder="Teléfono" required>
<input type="text" name="direccion" placeholder="Dirección de entrega" required>
<h3>Pago por transferencia</h3>
<p><strong>Alias:</strong> TECSERVIS.PAGOS</p>
<input type="text" name="alias_pagador" placeholder="Alias del pagador" required>
<input type="text" name="comprobante" placeholder="Número de comprobante" required>
<button type="submit">Enviar pedido</button>
<button type="button" onclick="cerrarCompra()">Cancelar</button>
</form></div>

<script>
function mostrarCatalogo(id){document.querySelectorAll('.catalogo').forEach(c=>c.style.display='none');document.getElementById(id).style.display='flex';}
function abrirCompra(producto,precio){document.getElementById('modalCompra').style.display='flex';document.getElementById('detalleProducto').innerText='Producto: '+producto+' | Precio: '+precio;document.getElementById('productoInput').value=producto;document.getElementById('precioInput').value=precio;}
function cerrarCompra(){document.getElementById('modalCompra').style.display='none';}
</script></section>