# Plan of Attack

This is my plan of attack for how to approach this challenge. I'll update this with any changes to the plan that emerge as time goes on. 

One branch for each "Sprint", merged into the main branch using a single PR: 
- [x] **PR 0:** Repo Setup: 
  - Use the initial PR as a "Sprint 0", that sets things up.
  - Add this doc and any other docs that make sense
  - This should only be merged in when I have been able to run the API in it's initial state. 
- [x] **PR 1 (Sprint 1):** Authentication Implementation:
  - Implementing simple authentication using API-Key
  - I'll come back to implement OAuth2 at the end if I have time.
  - See [README.md](../README.md)
- [ ] **PR 2 (Sprint 2):** Games CRUD
  - Implementing CRUD endpoints for the `game` resource.
  - See [README.md](../README.md)
- [ ] **PR 3 (Sprint 3):** Mods CRUD
  - Implementing CRUD endpoints for the `mod` resource.
  - See [README.md](../README.md)
- [ ] **PR 4**: Follow-Up Changes
  - If time permits, go back and implement OAuth2. 
  - Do a final sweep of the code as it currently stands.
  - Add any extra test cases that might make sense. 
  - Do a bit of manual testing.
  - Have a look through the spec at the bonus challenges and see if anything makes sense to implement.
  - Add any additional documentation that might be required. 
