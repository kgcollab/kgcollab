document.addEventListener('DOMContentLoaded', () => {
    fetchTests();
});

async function fetchTests() {
    try {
        const response = await fetch('/api/tests');
        if (!response.ok) {
            throw new Error('Failed to fetch tests');
        }
        const tests = await response.json();
        renderTests(tests);
    } catch (error) {
        console.error('Error:', error);
        document.getElementById('test-list').innerHTML = '<p>Error loading tests. Please try again later.</p>';
    }
}

function renderTests(tests) {
    const container = document.getElementById('test-list');
    container.innerHTML = '';

    tests.forEach(test => {
        const card = document.createElement('div');
        card.className = 'test-card';
        card.innerHTML = `
            <h3>${test.title}</h3>
            <div class="test-info">
                <span>${test.question_count} Questions</span>
                <span>${test.total_marks} Marks</span>
            </div>
            <div class="test-info">
                <span>${test.duration_minutes} Mins</span>
                <span>${test.language}</span>
            </div>
            <a href="/tests/${test.id}/instructions" class="btn btn-primary">Start Now</a>
        `;
        container.appendChild(card);
    });
}
