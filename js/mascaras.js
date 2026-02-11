function apenasNumeros(valor) {
  return valor.replace(/\D/g, '');
}

function formatarCpf(valor) {
  const numeros = apenasNumeros(valor).slice(0, 11);

  if (numeros.length <= 3) return numeros;
  if (numeros.length <= 6) return numeros.replace(/(\d{3})(\d+)/, '$1.$2');
  if (numeros.length <= 9) return numeros.replace(/(\d{3})(\d{3})(\d+)/, '$1.$2.$3');

  return numeros.replace(/(\d{3})(\d{3})(\d{3})(\d{2})/, '$1.$2.$3-$4');
}


function formatarTelefone(valor) {
  const numeros = apenasNumeros(valor).slice(0, 11);

  if (numeros.length <= 2) return `(${numeros}`;
  if (numeros.length <= 6) return `(${numeros.slice(0, 2)}) ${numeros.slice(2)}`;

  if (numeros.length === 11) {
    return `(${numeros.slice(0, 2)}) ${numeros.slice(2, 7)}-${numeros.slice(7)}`;
  }

  return `(${numeros.slice(0, 2)}) ${numeros.slice(2, 6)}-${numeros.slice(6)}`;
}

document.addEventListener('DOMContentLoaded', function () {
  const campoCpf = document.getElementById('cpf');
  const campoTelefone = document.getElementById('telefone');

  if (campoCpf) {
    campoCpf.addEventListener('input', function () {
      this.value = formatarCpf(this.value);
    });
  }

  if (campoTelefone) {
    campoTelefone.addEventListener('input', function () {
      this.value = formatarTelefone(this.value);
    });
  }
});
