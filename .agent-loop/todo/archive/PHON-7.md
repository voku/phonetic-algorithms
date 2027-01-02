# PHON-7: Add Swedish phonetic algorithm (sv)

- **Ticket:** PHON-7
- **Lane:** VERIFY
- **Status:** Selected
- **Domain:** phonetic
- **Created:** 2026-08-16T15:31:45+00:00
- **Updated:** 2027-01-02T11:26:17+00:00
- **Summary:** New PhoneticSwedish class for Swedish orthography, wired into Phonetic('sv').
- **Next:** Plan: å, ä and ö are written by their sound, because Swedish keyboards have them (finding.2026-08-16.a8a8e7).
- **Priority:** 7
- **Wave:** 4
- **Format version:** 1
- **Moved by:** agent-loop
- **Moved from:** DOING
- **Archive disposition:** completed
- **Archived by:** standing:agent-loop

## Agent Task Brief
Add PhoneticSwedish. Design note: k, g and sk are soft before the front vowels e, i, y, ä and ö, and hard before a, o, u and å. So the sje-sound rules (sj/skj/stj/sch, sk before a front vowel) and the tje-sound rules (tj/kj, k before a front vowel) have to run BEFORE UTF8::to_ascii folds å and ä to a and ö to o - unlike every language shipped so far, where the fold may happen first.
