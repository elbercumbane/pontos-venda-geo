<script setup>
import { reactive, watch } from 'vue'

const props = defineProps({
  latitude: {
    type: Number,
    required: true,
  },
  longitude: {
    type: Number,
    required: true,
  },
  erros: {
    type: Object,
    default: () => ({}),
  },
  aGuardar: {
    type: Boolean,
    default: false,
  },
})

const emit = defineEmits(['guardar', 'cancelar'])

const form = reactive({
  nome: '',
  categoria: 'mercearia',
  bairro: '',
  contacto: '',
})

watch(
  () => `${props.latitude},${props.longitude}`,
  () => {
    form.nome = ''
    form.categoria = 'mercearia'
    form.bairro = ''
    form.contacto = ''
  }
)

function mensagem(campo) {
  return props.erros[campo]?.[0] || ''
}

function enviar() {
  if (props.aGuardar) {
    return
  }

  emit('guardar', {
    nome: form.nome,
    categoria: form.categoria,
    bairro: form.bairro,
    contacto: form.contacto || null,
    latitude: props.latitude,
    longitude: props.longitude,
    origem: 'manual',
  })
}
</script>

<template>
  <form class="form-ponto" @submit.prevent="enviar">
    <h2>Novo ponto de venda</h2>
    <p class="coords">
      Latitude {{ latitude.toFixed(5) }}, longitude {{ longitude.toFixed(5) }}
    </p>
    <p v-if="mensagem('latitude') || mensagem('longitude')" class="erro">
      {{ mensagem('latitude') || mensagem('longitude') }}
    </p>

    <label>
      Nome
      <input v-model="form.nome" type="text" maxlength="255" />
      <span v-if="mensagem('nome')" class="erro">{{ mensagem('nome') }}</span>
    </label>

    <label>
      Categoria
      <select v-model="form.categoria">
        <option value="mercearia">mercearia</option>
        <option value="banca">banca</option>
        <option value="ambulante">ambulante</option>
        <option value="outro">outro</option>
      </select>
      <span v-if="mensagem('categoria')" class="erro">{{ mensagem('categoria') }}</span>
    </label>

    <label>
      Bairro
      <input v-model="form.bairro" type="text" maxlength="255" />
      <span v-if="mensagem('bairro')" class="erro">{{ mensagem('bairro') }}</span>
    </label>

    <label>
      Contacto (opcional)
      <input v-model="form.contacto" type="text" maxlength="30" />
      <span v-if="mensagem('contacto')" class="erro">{{ mensagem('contacto') }}</span>
    </label>

    <div class="accoes">
      <button type="submit" :disabled="aGuardar">
        {{ aGuardar ? 'A guardar...' : 'Guardar' }}
      </button>
      <button type="button" class="secundario" @click="emit('cancelar')">
        Cancelar
      </button>
    </div>
  </form>
</template>

<style scoped>
.form-ponto {
  display: grid;
  gap: 12px;
  padding: 16px 20px;
  background: #fff;
  border-bottom: 1px solid #e5e1d8;
}

h2 {
  margin: 0;
  font-size: 1.1rem;
}

.coords {
  margin: 0;
  color: #52606d;
}

label {
  display: grid;
  gap: 4px;
  font-weight: 600;
}

input,
select {
  font: inherit;
  padding: 8px 10px;
  border: 1px solid #cbd2d9;
  border-radius: 6px;
}

.erro {
  color: #c92a2a;
  font-weight: 500;
}

.accoes {
  display: flex;
  gap: 8px;
}

button {
  font: inherit;
  padding: 8px 14px;
  border: 0;
  border-radius: 6px;
  background: #1c7ed6;
  color: #fff;
  cursor: pointer;
}

button.secundario {
  background: #e5e1d8;
  color: #1f2933;
}

button:disabled {
  opacity: 0.7;
  cursor: wait;
}
</style>
