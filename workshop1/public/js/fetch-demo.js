const API = 'https://jsonplaceholder.typicode.com';

// Demo 1: Async GET with error handling
async function demo() {
    try {
        const response = await fetch(`${API}/posts/1`);
        if (!response.ok) {
            throw new Error(`HTTP error: ${response.status}`);
        }
        const data = await response.json();
        console.log('GET success:', data);
    } catch (error) {
        console.error('GET failed:', error.message);
    }
}

demo();

// Demo 2: POST request with JSON body
async function demo() {
    try {
        const response = await fetch(`${API}/posts`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                title: 'Week 5 Tutorial',
                body: 'Learning fetch with Laravel',
                userId: 1,
            }),
        });
        if (!response.ok) {
            throw new Error(`HTTP error: ${response.status}`);
        }
        const data = await response.json();
        console.log('POST success:', data);
    } catch (error) {
        console.error('POST failed:', error.message);
    }
}

demo();

// Demo 3: AbortController cancel demo
async function demo() {
    const controller = new AbortController();

    setTimeout(() => {
        controller.abort();
        console.log('Request aborted');
    }, 1);

    try {
        const response = await fetch(`${API}/posts`, {
            signal: controller.signal,
        });
        const data = await response.json();
        console.log('AbortController demo data:', data);
    } catch (error) {
        if (error.name === 'AbortError') {
            console.log('Fetch aborted as expected');
        } else {
            console.error('Unexpected error:', error.message);
        }
    }
}

demo();
