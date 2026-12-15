export interface Klasse {
  id: number
  bezeichnung: string
  abteilung: string
  schulstufe: number
  schuelerAnzahl: number
}

export interface NeueKlasse {
  bezeichnung: string
  schulstufe: number
  schuelerAnzahl: number
  abteilung: number
}
const API_URL = (import.meta.env.VITE_API_URL ?? 'http://localhost').replace(/\/$/, '')
const URL = `${API_URL}/api/klassen`

async function fehlerAusAntwort(res: Response): Promise<Error> {
  try {
    const body = await res.json()
    if (Array.isArray(body.fehler) && body.fehler.length > 0) {
      return new Error(body.fehler.join(' '))
    }
    if (typeof body.message === 'string') {
      return new Error(body.message)
    }
  } catch {
    // Antwort war kein JSON, dann gilt die Standardmeldung
  }
  return new Error(`Anfrage fehlgeschlagen (${res.status}).`)
}

export const klasseService = {
  async liste(): Promise<Klasse[]> {
    const res = await fetch(URL)
    if (!res.ok) throw await fehlerAusAntwort(res)
    return res.json()
  },

  async erstellen(daten: NeueKlasse): Promise<string> {
    const res = await fetch(URL, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify(daten),
    })
    if (!res.ok) throw await fehlerAusAntwort(res)
    const body = await res.json()
    return body.message
  },
}