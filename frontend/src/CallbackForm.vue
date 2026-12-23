<script setup>
import { ref, reactive, computed, onMounted, onBeforeUnmount, nextTick } from 'vue'

const props = defineProps({
  formData: { type: Object, required: true },
  openDelay: { type: Number, default: 20 },
})

const isOpen    = ref(false)
const isSent    = ref(false)
const isSending = ref(false)
const serverError = ref('')

const values = reactive({})
const errors = reactive({})

let timerId = null
let escHandler = null

function initValues() {
  for (const f of props.formData.fields) {
    values[f.inputName] = f.type === 'checkbox' ? false : ''
    errors[f.inputName] = ''
  }
}

function open()  { isOpen.value = true;  document.body.classList.add('cb-lock') }
function close() { isOpen.value = false; document.body.classList.remove('cb-lock') }

function onKeydown(e) { if (e.key === 'Escape') close() }

const PHONE_RE = /^[\d\s()+\-]{10,20}$/

function validateField(field) {
  const v = values[field.inputName]
  const label = field.label || 'Поле'

  if (field.required) {
    if (field.type === 'checkbox' && !v) return 'Необходимо согласие'
    if (field.type !== 'checkbox' && (v === '' || v === null || v === undefined)) {
      return `Заполните поле «${label}»`
    }
  }

  if (field.type === 'tel' && v) {
    if (!PHONE_RE.test(String(v).trim())) return 'Введите корректный телефон'
  }
  return ''
}

function validateAll() {
  let ok = true
  for (const f of props.formData.fields) {
    const err = validateField(f)
    errors[f.inputName] = err
    if (err) ok = false
  }
  return ok
}

function onBlur(field) {
  errors[field.inputName] = validateField(field)
}

async function submit() {
  serverError.value = ''
  if (!validateAll()) {
    const first = props.formData.fields.find(f => errors[f.inputName])
    if (first) {
      await nextTick()
      document.querySelector(`[name="${first.inputName}"]`)?.focus()
    }
    return
  }

  isSending.value = true
  try {
    const body = new FormData()
    body.append('WEB_FORM_ID', props.formData.formId)
    body.append('web_form_submit', 'Y')
    body.append('sessid', props.formData.sessid)

    for (const f of props.formData.fields) {
      const v = values[f.inputName]
      if (f.type === 'checkbox') {
        if (v) body.append(f.inputName, f.options?.[0]?.value ?? 'Y')
      } else {
        body.append(f.inputName, v)
      }
    }

    const resp = await fetch(props.formData.submitUrl, {
      method: 'POST',
      body,
      credentials: 'same-origin',
      headers: { 'X-Requested-With': 'XMLHttpRequest' },
    })
    if (!resp.ok) throw new Error('HTTP ' + resp.status)

    isSent.value = true
  } catch (e) {
    serverError.value = 'Не удалось отправить форму. Попробуйте позже.'
    console.error(e)
  } finally {
    isSending.value = false
  }
}

onMounted(() => {
  initValues()
  timerId = setTimeout(open, props.openDelay * 1000)
  escHandler = onKeydown
  window.addEventListener('keydown', escHandler)
})

onBeforeUnmount(() => {
  if (timerId) clearTimeout(timerId)
  window.removeEventListener('keydown', escHandler)
  document.body.classList.remove('cb-lock')
})

const title = computed(() => 'Обратный звонок')

</script>

<template>
  <Teleport to="body">
    <Transition name="cb-fade">
      <div v-if="isOpen" class="cb-backdrop" @click.self="close">
        <div class="cb-modal" role="dialog" aria-modal="true" :aria-label="title">

          <button class="cb-close" type="button" aria-label="Закрыть" @click="close">×</button>

          <h3 class="cb-title">{{ title }}</h3>

          <div v-if="isSent" class="cb-success">
            <p>Спасибо! Ваша заявка принята. Мы свяжемся с вами в ближайшее время.</p>
            <button class="cb-btn" type="button" @click="close">Закрыть</button>
          </div>

          <form v-else class="cb-form" @submit.prevent="submit">
            <div
                v-for="f in formData.fields"
                :key="f.inputName"
                class="cb-field"
                :class="{ 'cb-field--error': errors[f.inputName] }"
            >
              <template v-if="f.type === 'checkbox'">
                <label class="cb-checkbox">
                  <input
                      type="checkbox"
                      :name="f.inputName"
                      v-model="values[f.inputName]"
                      @blur="onBlur(f)"
                  />
                  <span v-html="f.label"></span>
                  <span v-if="f.required" class="cb-req">*</span>
                </label>
              </template>

              <template v-else-if="f.type === 'textarea'">
                <label class="cb-label">
                  {{ f.label }} <span v-if="f.required" class="cb-req">*</span>
                </label>
                <textarea
                    :name="f.inputName"
                    rows="3"
                    v-model="values[f.inputName]"
                    @blur="onBlur(f)"
                />
              </template>

              <template v-else>
                <label class="cb-label">
                  {{ f.label }} <span v-if="f.required" class="cb-req">*</span>
                </label>
                <input
                    :type="f.type"
                    :name="f.inputName"
                    :placeholder="f.placeholder"
                    v-model="values[f.inputName]"
                    @blur="onBlur(f)"
                />
              </template>

              <small v-if="errors[f.inputName]" class="cb-error">{{ errors[f.inputName] }}</small>
            </div>

            <p v-if="serverError" class="cb-server-error">{{ serverError }}</p>

            <button class="cb-btn" type="submit" :disabled="isSending">
              {{ isSending ? 'Отправка…' : 'Отправить' }}
            </button>
          </form>

        </div>
      </div>
    </Transition>
  </Teleport>
</template>

<style>
:root {
  --cb-bg: #fff;
  --cb-radius: 14px;
  --cb-accent: #2f6fed;
  --cb-error: #d43b3b;
  --cb-text: #1e2230;
}

body.cb-lock { overflow: hidden; }

.cb-backdrop {
  position: fixed; inset: 0; z-index: 9999;
  background: rgba(15, 20, 35, .55);
  display: flex; align-items: center; justify-content: center;
  padding: 16px;
}

.cb-modal {
  position: relative;
  width: 100%; max-width: 460px;
  background: var(--cb-bg);
  border-radius: var(--cb-radius);
  padding: 28px 24px 24px;
  box-shadow: 0 20px 60px rgba(0,0,0,.25);
  max-height: calc(100vh - 32px);
  overflow-y: auto;
}

.cb-close {
  position: absolute; top: 10px; right: 12px;
  border: 0; background: transparent; cursor: pointer;
  font-size: 28px; line-height: 1; color: #888;
}
.cb-close:hover { color: #333; }

.cb-title { margin: 0 0 18px; font-size: 22px; color: var(--cb-text); }

.cb-form { display: flex; flex-direction: column; gap: 14px; }

.cb-field { display: flex; flex-direction: column; gap: 6px; }

.cb-label { font-size: 14px; color: #4a4f5c; }

.cb-req { color: var(--cb-error); }

.cb-field input[type="text"],
.cb-field input[type="tel"],
.cb-field input[type="number"],
.cb-field input[type="date"],
.cb-field input[type="password"],
.cb-field textarea,
.cb-field select {
  padding: 10px 12px;
  border: 1px solid #cfd6e4;
  border-radius: 8px;
  font-size: 15px;
  background: #fff;
  transition: border-color .15s, box-shadow .15s;
}
.cb-field input:focus,
.cb-field textarea:focus,
.cb-field select:focus {
  outline: none;
  border-color: var(--cb-accent);
  box-shadow: 0 0 0 3px rgba(47,111,237,.15);
}

.cb-field--error input,
.cb-field--error textarea,
.cb-field--error select { border-color: var(--cb-error); }

.cb-error { color: var(--cb-error); font-size: 12px; }

.cb-checkbox { display: flex; gap: 8px; align-items: flex-start; font-size: 13px; color: #4a4f5c; }
.cb-checkbox input { margin-top: 3px; }
.cb-checkbox a { color: var(--cb-accent); text-decoration: underline; }

.cb-btn {
  margin-top: 6px;
  padding: 12px 18px;
  border: 0; border-radius: 10px;
  background: var(--cb-accent); color: #fff;
  font-size: 16px; font-weight: 600;
  cursor: pointer; transition: opacity .15s;
}
.cb-btn:disabled { opacity: .6; cursor: default; }

.cb-success { text-align: center; padding: 10px 0 6px; font-size: 15px; color: var(--cb-text); }
.cb-success .cb-btn { margin-top: 14px; width: 100%; }

.cb-server-error { color: var(--cb-error); font-size: 13px; margin: 0; }

@media (max-width: 480px) {
  .cb-modal { padding: 22px 16px 18px; border-radius: 12px; }
  .cb-title { font-size: 19px; }
}
</style>