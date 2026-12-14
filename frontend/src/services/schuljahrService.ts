/**
 * Basis-URL des Backends. Kann über VITE_API_URL in der .env gesetzt werden,
 * z. B. VITE_API_URL=http://localhost
 */
const API_URL = (import.meta.env.VITE_API_URL ?? 'http://localhost').replace(/\/$/, '')
const SCHULJAHR_ENDPOINT = `${API_URL}/api/schuljahr/`

export async function ladeSchuljahr() {
    try {
        const res = await fetch(SCHULJAHR_ENDPOINT, {
            headers: {
                "Accept": 'application/json'
            }
        })
        if (!res.ok) throw new Error(`HTTP ${res.status}`)
        return (await res.json())
    } catch (err) {
        throw err
    }
}

export async function setSchuljahr(schuljahr: string) {
    try {
        const res = await fetch(SCHULJAHR_ENDPOINT, {
            method: 'PUT',
            headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
            credentials: 'include',
            body: JSON.stringify(schuljahr),
        })
        if (!res.ok) throw new Error(`HTTP ${res.status}`)
        return (await res.json())
    } catch (err) {
        throw err
    }
}