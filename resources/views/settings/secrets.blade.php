<form id="secretsForm">
    @csrf
    @foreach(\App\Enums\SecretType::cases() as $platform)
        <div class="mb-4">
            <label class="form-label fw-bold">{{ ucfirst($platform->value) }} API Secret</label>
            <div class="input-group">
                <input type="text" name="secrets[{{ $platform->value }}]" 
                       class="form-control" id="input-{{ $platform->value }}"
                       value="{{ $secrets[$platform->value]->secret ?? '' }}" readonly>
                
                <!-- زر الإنشاء -->
                <button type="button" class="btn btn-primary" 
                        onclick="generateAndSave('{{ $platform->value }}')">
                    Generate
                </button>

                <!-- زر النسخ -->
                <button type="button" class="btn btn-secondary" 
                        onclick="copySecret('{{ $platform->value }}')" title="نسخ المفتاح">
                    Copy
                </button>
            </div>
        </div>
    @endforeach
</form>

<script>
// دالة التوليد والحفظ التلقائي
async function generateAndSave(type) {
    const uniqueSecret = 'sk_' + crypto.randomUUID().replace(/-/g, '') + Math.random().toString(36).substring(2, 10);
    const inputField = document.getElementById('input-' + type);
    inputField.value = uniqueSecret;

    try {
        const response = await fetch("{{ route('secrets.store') }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({
                secrets: { [type]: uniqueSecret }
            })
        });

        if (response.ok) {
            alert('تم توليد وحفظ المفتاح لـ ' + type);
        }
    } catch (error) {
        console.error('Error:', error);
    }
}

// دالة النسخ
function copySecret(type) {
    const copyText = document.getElementById('input-' + type);
    if (!copyText.value) {
        alert('لا يوجد مفتاح لنسخه!');
        return;
    }
    
    // نسخ النص إلى الحافظة
    navigator.clipboard.writeText(copyText.value).then(() => {
        alert('تم نسخ المفتاح بنجاح');
    });
}
</script>
