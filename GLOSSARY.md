# Transaction Ledger

Tracks personal or business financial transactions, check references, and aggregate income/expense balances.

## Language

**Transaction**:
A single financial ledger entry consisting of a date, optional check number, description, and signed monetary amount.
_Avoid_: Record, row, entry

**Check Number**:
The numeric identifier on a check-backed transaction, also used to derive its URL slug and lookup target.
_Avoid_: Transaction ID, ref

**Totals**:
The aggregate summary across a set of transactions: net total, total income, and total expenses.
_Avoid_: Total, balance
