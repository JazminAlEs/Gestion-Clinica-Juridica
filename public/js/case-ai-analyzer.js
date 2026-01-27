document.addEventListener('DOMContentLoaded', function () {
    // Solo ejecutar en páginas de crear/editar casos
    if (!window.location.href.includes('LegalCase')) return;

    const descriptionField = document.querySelector('textarea[name*="description"]');
    if (!descriptionField) {
        console.log('⚠️ No se encontró el textarea de descripción');
        return;
    }

    // Crear botón e inyectarlo después del textarea
    const wrapper = descriptionField.closest('.form-group');
    if (!wrapper) {
        console.log('⚠️ No se encontró el wrapper del formulario');
        return;
    }

    const btnContainer = document.createElement('div');
    btnContainer.className = 'mt-2';
    btnContainer.innerHTML = `
        <button type="button" id="btn-analyze-case-ai" class="btn btn-info btn-sm">
            <i class="fa fa-robot"></i> 🤖 Analizar caso con IA
        </button>
        <small class="text-muted ms-2">Groq - análisis jurídico automático</small>
    `;

    const aiBox = document.createElement('div');
    aiBox.id = 'ai-suggestion-box';
    aiBox.style.display = 'none';
    aiBox.className = 'alert alert-info mt-3';
    aiBox.innerHTML = `
        <h6 class="alert-heading">
            <i class="fa fa-lightbulb"></i> 💡 Sugerencia de la IA
        </h6>
        <div id="ai-suggestion-content"></div>
        <hr>
        <button type="button" class="btn btn-sm btn-secondary" id="btn-close-ai">Cerrar</button>
    `;

    const hiddenInput = document.createElement('input');
    hiddenInput.type = 'hidden';
    hiddenInput.name = 'LegalCase[aiSuggestion]';
    hiddenInput.id = 'ai-suggestion-data';

    wrapper.appendChild(btnContainer);
    wrapper.appendChild(aiBox);
    wrapper.appendChild(hiddenInput);

    console.log('✅ IA Button inyectado correctamente');

    // Event listener del botón
    document.getElementById('btn-analyze-case-ai').addEventListener('click', async function () {
        const description = descriptionField.value.trim();

        if (!description) {
            alert('Por favor, escribe primero una descripción del caso');
            return;
        }

        console.log('📤 Enviando a la IA:', description.substring(0, 50) + '...');

        this.disabled = true;
        this.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Analizando...';

        try {
            const response = await fetch('/api/case/analyze', {
                method: 'POST',
                headers: {'Content-Type': 'application/json'},
                body: JSON.stringify({description: description})
            });

            const data = await response.json();
            console.log('📥 Respuesta de la IA:', data);

            if (data.success && data.analysis) {
                const analysis = data.analysis;

                document.getElementById('ai-suggestion-data').value = JSON.stringify(analysis);

                document.getElementById('ai-suggestion-content').innerHTML = `
                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>Tipo de caso:</strong> 
                                <span class="badge bg-primary">${analysis.tipo}</span>
                            </p>
                            <p><strong>Confianza:</strong> 
                                <span class="badge bg-${analysis.confianza === 'alta' ? 'success' : 'warning'}">${analysis.confianza}</span>
                            </p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Plazos urgentes:</strong><br>
                                <small>${analysis.plazos_urgentes}</small>
                            </p>
                        </div>
                    </div>
                    
                    <p><strong>Documentos necesarios:</strong></p>
                    <ul class="mb-2">
                        ${analysis.documentos_necesarios.map(doc => `<li>${doc}</li>`).join('')}
                    </ul>
                    
                    <p><strong>Observaciones:</strong><br>
                        <small>${analysis.observaciones}</small>
                    </p>
                    
                    <p><strong>Siguiente paso:</strong><br>
                        <small class="text-primary">${analysis.siguiente_paso}</small>
                    </p>
                `;

                document.getElementById('ai-suggestion-box').style.display = 'block';
                document.getElementById('ai-suggestion-box').scrollIntoView({behavior: 'smooth', block: 'nearest'});

                // Auto-rellenar tipo
                const typeSelect = document.querySelector('select[name*="type"]');
                if (typeSelect) {
                    console.log('🔍 Buscando tipo:', analysis.tipo);
                    const option = Array.from(typeSelect.options).find(
                        opt => opt.text.toLowerCase().includes(analysis.tipo.toLowerCase())
                    );
                    if (option) {
                        console.log('✅ Tipo autoseleccionado:', option.text);
                        typeSelect.value = option.value;
                        typeSelect.dispatchEvent(new Event('change'));
                    }
                }
            } else {
                alert('Error: ' + (data.error || 'Error desconocido'));
            }

        } catch (error) {
            console.error('❌ Error:', error);
            alert('Error al conectar con la IA: ' + error.message);
        } finally {
            this.disabled = false;
            this.innerHTML = '<i class="fa fa-robot"></i> 🤖 Analizar caso con IA';
        }
    });

    document.getElementById('btn-close-ai').addEventListener('click', function () {
        document.getElementById('ai-suggestion-box').style.display = 'none';
    });
});
