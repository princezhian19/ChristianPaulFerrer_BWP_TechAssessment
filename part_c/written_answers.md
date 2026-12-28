# Part C — Written scenarios

## Q1

I start by assuming a more experienced colleague knows something I do not. That might be a past incident, a client constraint, or a convention the team already chose. Before I suggest a change I read the code and the recent history, then I ask what shaped the current approach. I bring one observation, the effect on the user or the system, and a small alternative, and I invite them to correct me.

I put that in the channel the team already uses for review, as a short note rather than a surprise rewrite of their branch. If the idea is risky I offer to pair, or to try it on a side branch, so they can see the result instead of debating it in the abstract. I tie the suggestion to something we can both check: a failing test, a security issue, or the steps a reviewer will use to verify the change.

I accept edits to my idea in the same conversation. The point is a better system and a shared understanding. When they are busy I leave the question, the evidence, and a proposed next step, and I follow their lead on timing. After we ship I write down what I learned, so the next suggestion is more precise. That habit builds the trust that makes a later disagreement easier to handle.

## Q2

I separate "I think this design is better" from "this will harm the user or the system." If it is a preference, I state my reasoning once, listen for the constraint I missed, and then support the decision they own. I do not repeat the same argument in the pull request, in chat, and again in standup.

If I still believe my approach is better on a concrete point, I make that point specific: the failure mode, the evidence, and what I would measure. I ask what would change their mind, and I offer a small experiment, such as a test or a short spike, instead of a longer debate. I keep the conversation about the work.

When the decision is theirs to make, I record the disagreement briefly on the ticket or the pull request so the reason is visible later, then I implement the agreed approach cleanly. I raise it again only if new evidence appears, or if the risk is security, data loss, or a commitment we cannot keep. If we still cannot resolve it, I ask for a short decision with a third person who owns the area, and I present both options with the trade-off. Once that decision is made I follow it in public, and I do not relitigate it with the rest of the team.

## Q3

I would not start by designing screens or a database. I would start by learning why the client asked now, who feels the pain, and what a bad outcome costs them. In the first conversation I ask them to walk through the work as it happens today, including the spreadsheet, the email, and the phone call they use when the current process fails. I listen for the decision they are trying to make, not only for the feature name they used.

From that I write a one-page problem statement in their words and read it back. It names the users, what they do, what "done" means for the first release, and what we are not building yet. I ask them to correct it. Vague agreement is a warning, so I turn the statement into three to five scenarios a real user can recognise, each with a check we can observe. For a property business that might be "a partner can see which of their units are still available," rather than "build a portal."

I then sketch the smallest workflow that covers those scenarios and review it with the client and with one person who will use it every week. I prefer a paper or clickable flow over a long specification. We mark each step as in the first release, later, or out of scope. I estimate only that first slice, name the risks and the open questions, and agree how we will know the slice worked.

During delivery I show working software on a short cadence, and I keep a visible list of decisions and assumptions. When a new request appears I attach it to a scenario and ask what it displaces. I do not silently absorb it. I keep the data model and the API behind the scenarios we agreed, so a screen can change without pretending the requirements were complete on day one. At the end of the first slice we look at the success checks together and choose the next slice from what we learned, not from the original wish list.



Note: Thank you and these are all my answers, humbly looking forward to having a chance for the next process. I'm very positive and excited to know more about this job that I am applying for.

Best regards,
Christian Paul Ferrer