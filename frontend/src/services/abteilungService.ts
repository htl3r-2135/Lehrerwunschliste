const API_URL = (import.meta.env.VITE_API_URL ?? 'http://localhost').replace(/\/$/, '')
const ABTEILUNG_ENDPOINT = `${API_URL}/api/abteilung/`

export interface Abteilung {
  id: number
  name: string
  klassen: number
}

async function apiRequest<T>(path: string, options: RequestInit = {}): Promise<T> {
  const response = await fetch(path, {
    ...options,
    headers: {
      Accept: 'application/json',
      ...(options.body ? { 'Content-Type': 'application/json' } : {}),
      ...options.headers,
    },
  })

  const data: unknown = await response.json().catch(() => null)
  if (!response.ok) {
    const message =
      typeof data === 'object'
      && data !== null
      && 'message' in data
      && typeof data.message === 'string'
        ? data.message
        : `HTTP ${response.status}`
    throw new Error(message)
  }

  return data as T
}

export function ladeAbteilungen(): Promise<Abteilung[]> {
  return apiRequest<Abteilung[]>(ABTEILUNG_ENDPOINT)
}

export function erstelleAbteilung(name: string): Promise<Abteilung> {
  return apiRequest<Abteilung>(ABTEILUNG_ENDPOINT, {
    method: 'POST',
    body: JSON.stringify({ name }),
  })
}

export function aktualisiereAbteilung(id: number, name: string): Promise<Abteilung> {
  return apiRequest<Abteilung>(`${ABTEILUNG_ENDPOINT}${id}`, {
    method: 'PUT',
    body: JSON.stringify({ name }),
  })
}

export function loescheAbteilung(id: number): Promise<{ message: string }> {
  return apiRequest<{ message: string }>(`${ABTEILUNG_ENDPOINT}${id}`, {
    method: 'DELETE',
  })
}
