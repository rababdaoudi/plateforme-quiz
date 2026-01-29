document.addEventListener('DOMContentLoaded', function() {
    const typeSelect = document.getElementById('type');
    const answersContainer = document.getElementById('answers-container');
    const addAnswerBtn = document.getElementById('add-answer-btn');
    
    // Function to render answer inputs based on type
    function renderAnswerInputs() {
        const type = typeSelect.value;
        answersContainer.innerHTML = ''; // Clear existing
        addAnswerBtn.style.display = 'inline-block';

        if (type === 'qcm' || type === 'reponse_courte') { // qcm acts like multiple choice here
            addAnswerField(type);
            addAnswerField(type); // Start with 2 options
        } else if (type === 'vrai_faux') {
            addAnswerBtn.style.display = 'none';
            addFixedAnswer('Vrai', true);
            addFixedAnswer('Faux', false);
        } else if (type === 'texte_libre') {
            addAnswerBtn.style.display = 'none';
            answersContainer.innerHTML = '<p class="text-muted">Réponse libre (correction manuelle ou par mot-clé simple).</p>';
        }
    }

    function addAnswerField(type) {
        const index = answersContainer.children.length;
        const div = document.createElement('div');
        div.className = 'answer-row';
        div.style.display = 'flex';
        div.style.gap = '10px';
        div.style.marginBottom = '10px';
        div.style.alignItems = 'center';

        let inputType = 'radio'; // Default for QCM single choice
        // If we wanted multiple correct answers support, we'd use checkbox. 
        // For 'qcm' in schema usually implies one or multiple. Let's assume one correct for simplicity or checkbox for multiple.
        // Let's use checkbox to be flexible.
        inputType = 'checkbox'; 

        const html = `
            <input type="text" name="reponses[${index}][text]" class="form-control" placeholder="Réponse ${index + 1}" required style="flex: 1;">
            <label style="display: flex; align-items: center; gap: 5px; white-space: nowrap;">
                <input type="${inputType}" name="reponses[${index}][correct]" value="1">
                Correcte ?
            </label>
            <button type="button" class="btn btn-danger btn-sm remove-answer" style="padding: 5px 10px;">&times;</button>
        `;
        div.innerHTML = html;
        answersContainer.appendChild(div);

        // Attach event listener to remove button
        div.querySelector('.remove-answer').addEventListener('click', function() {
            div.remove();
        });
    }

    function addFixedAnswer(text, isCorrect) {
        // For Vrai/Faux
        const index = answersContainer.children.length;
        const div = document.createElement('div');
        div.className = 'answer-row';
        div.style.marginBottom = '10px';
        
        div.innerHTML = `
            <input type="hidden" name="reponses[${index}][text]" value="${text}">
            <label style="display: flex; align-items: center; gap: 10px; font-weight: bold;">
                <input type="radio" name="vrai_faux_selection" value="${index}">
                ${text}
            </label>
        `;
        answersContainer.appendChild(div);
    }

    // Event Listeners
    typeSelect.addEventListener('change', renderAnswerInputs);
    addAnswerBtn.addEventListener('click', () => addAnswerField(typeSelect.value));

    // Initialize
    renderAnswerInputs();
});
