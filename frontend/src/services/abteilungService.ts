const API_URL = (import.meta.env.VITE_API_URL ?? 'http://localhost').replace(/\/$/, '')
const ABTEILUNG_ENDPOINT = `${API_URL}/api/abteilung/`

export interface Abteilung {
  id: number
  name: string
  klassen: number
}

async function apiRequest(path: string, options: RequestInit = {}): Promise<any> {
  const response = await fetch(path, {
    ...options,
    headers: {
      Accept: 'application/json',
      ...(options.body ? { 'Content-Type': 'application/json' } : {}),
      ...options.headers,
    },
  })

  const data = await response.json().catch(() => null)
  if (!response.ok) {
    throw new Error(data?.message ?? `HTTP ${response.status}`)
  }

  return data
}

export function ladeAbteilungen(): Promise<Abteilung[]> {
  return apiRequest(ABTEILUNG_ENDPOINT)
}

export function erstelleAbteilung(name: string): Promise<Abteilung> {
  return apiRequest(ABTEILUNG_ENDPOINT, {
    method: 'POST',
    body: JSON.stringify({ name }),
  })
}

export function aktualisiereAbteilung(id: number, name: string): Promise<Abteilung> {
  return apiRequest(`${ABTEILUNG_ENDPOINT}${id}`, {
    method: 'PUT',
    body: JSON.stringify({ name }),
  })
}

export function loescheAbteilung(id: number): Promise<{ message: string }> {
  return apiRequest(`${ABTEILUNG_ENDPOINT}${id}`, {
    method: 'DELETE',
  })
}
