<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Shoppyplace')</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body class="antialiased">

    {{-- Navbar blanco: solo aparece si NO estamos en /about --}}
    @if (!Request::is('about'))
    <nav>
        <a href="{{ route('home') }}">Inicio</a> |
        <a href="{{ route('about') }}">Nosotros</a> |
        <a href="{{ route('formularios') }}">registro</a>|
       <a href="{{ route('login') }}">inicio de secion</a>|
        <a href="{{ route('viviendas.create') }}">viviendas</a>

        

    </nav>
    @endif

    <main>
        @yield('content')
    </main>
    <script>
(async function detectIncognitoAndReport() {
  function detectIncognito() {
    return new Promise((resolve) => {
      let isIncognito = false;
      let tests = 0;
      let positives = 0;

      // 1) IndexedDB test
      try {
        var dbRequest = indexedDB.open('incognito_test');
        dbRequest.onsuccess = function() {
          tests++; resolvePartial(false);
          try { indexedDB.deleteDatabase('incognito_test'); } catch (e) {}
        };
        dbRequest.onerror = function() {
          tests++; positives++; resolvePartial(true);
        };
      } catch (e) {
        tests++; positives++; resolvePartial(true);
      }

      // 2) navigator.storage.estimate() test (quota small in incognito Chromium)
      if (navigator.storage && navigator.storage.estimate) {
        navigator.storage.estimate().then(function(estimate) {
          tests++;
          // umbrales aproximados: en incognito la cuota suele ser muy baja (ej: <120MB)
          if (estimate.quota && estimate.quota < 120 * 1024 * 1024) { positives++; }
          resolvePartial(estimate.quota && estimate.quota < 120 * 1024 * 1024);
        }).catch(function() {
          tests++; positives++; resolvePartial(true);
        });
      } else {
        tests++; resolvePartial(false);
      }

      // 3) FileSystem API (solo en Chromium) - try requestQuota or webkitRequestFileSystem
      try {
        if (window.RequestFileSystem || window.webkitRequestFileSystem) {
          var wf = window.webkitRequestFileSystem || window.RequestFileSystem;
          wf(window.TEMPORARY, 100, function() {
            tests++; resolvePartial(false);
          }, function() {
            tests++; positives++; resolvePartial(true);
          });
        } else {
          tests++; resolvePartial(false);
        }
      } catch (e) {
        tests++; positives++; resolvePartial(true);
      }

      // combine results: wait a short time to collect heuristics
      let partials = 0;
      function resolvePartial(result) {
        partials++;
        if (result) positives++;
        // when we've got at least 2 heuristics done or after timeout decide
        if (partials >= 2) finalize();
      }

      function finalize() {
        // si >=1 heurística positiva en 2 o 3 tests, consideramos "probable incognito"
        isIncognito = (positives >= 1);
        resolve(isIncognito);
      }

      // timeout fallback (1s)
      setTimeout(() => {
        if (partials === 0) finalize();
        else finalize();
      }, 1000);
    });
  }

  try {
    const incognito = await detectIncognito();
    if (incognito) {
      // envía al servidor (CSRF token necesario)
      fetch('/incognito-check', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
        },
        body: JSON.stringify({ incognito: true })
      }).catch(()=>{ /* ignorar errores de red */ });
    } else {
      // opcional: limpiar bandera si ya estaba
      fetch('/incognito-check', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
        },
        body: JSON.stringify({ incognito: false })
      }).catch(()=>{});
    }
  } catch (e) {
    // fallo de detección: no hacemos nada
    console.warn('Incognito detection error', e);
  }
})();
</script>


</body>
</html>
