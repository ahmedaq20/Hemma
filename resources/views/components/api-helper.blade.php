<script>
async function submitApiForm(formId, endpoint) {
  const form = document.getElementById(formId)
  const formData = new FormData(form)
  const payload = Object.fromEntries(formData.entries())

  const response = await fetch(endpoint, {
    method: 'POST',
    headers: {
      'Accept': 'application/json',
      'Content-Type': 'application/json',
      'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
    },
    body: JSON.stringify(payload),
  })

  const data = await response.json()
  alert(response.ok ? 'تم بنجاح' : JSON.stringify(data))
}
</script>
