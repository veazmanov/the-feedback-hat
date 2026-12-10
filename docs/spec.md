# Brief (as written by Victor, 2026-12-10)

please create a no-login app called the-feedback-hat which does the following:

you can create a "session" which will live at /s/some-7-character-string

in a session you can add users (a user has both an email address and a name)

the app works out a way for each user to get feedback from between two and three people

(or just 1 if there are only two users)

## Decisions

- Everyone gets feedback from min(3, n − 1) people: 1 with two people, 2 with three, 3 with four or more.
  Reason: "between two and three", taking the most feedback the group allows.
- People sit in a shuffled circle and each gives feedback to the next k people. Reason: everyone gives
  exactly as much as they get, nobody is paired with themselves or with the same person twice.
- The draw is seeded (session seed + who is in it), so it doesn't change between page loads.
  It changes when someone joins or leaves, or when someone presses "Shake the hat".
- No accounts: anyone with the session link can add, remove and reshuffle. Codes use 7 characters from
  a 32-letter alphabet without look-alikes (about 34 billion codes).
- No email is sent.
