{% extends 'base.mvc.php' %}
{% block title %}Transactions{% endblock %}
{% block head %}
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
            text-align: center;
        }

        table tr th,
        table tr td {
            padding: 5px;
            border: 1px #eee solid;
        }

        tfoot tr th,
        tfoot tr td {
            font-size: 20px;
        }

        tfoot tr th {
            text-align: right;
        }
    </style>
{% endblock %}
{% block content %}
    <div>
        <a href="/transactions/insert">Create new Transaction</a>
        <div>
            <table>
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Check #</th>
                        <th>Description</th>
                        <th>Amount</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    {% if (! empty($transactions)): %}
                    {% foreach ($transactions as $transaction): %}
                    <tr>
                        <td>{{ formatDate($transaction['date']) }}</td>
                        <td>{{ $transaction['checkNumber'] }}</td>
                        <td>{{ $transaction['description'] }}</td>
                        <td>
                            {% if ($transaction['amount'] < 0): %}
                            <span style="color: red;">
                                {{ formatDollarAmount($transaction['amount']) }}
                            </span>
                            {% elseif ($transaction['amount'] > 0): %}
                            <span style="color: green;">
                                {{ formatDollarAmount($transaction['amount']) }}
                            </span>
                            {% else: %}
                            {{ formatDollarAmount($transaction['amount']) }}
                            {% endif %}
                        </td>
                        <td>
                            {% if ($transaction['checkNumber'] !== ''): %}
                            <a href="/transactions/{{ $transaction['checkNumber'] }}">View</a>
                            <a href="/transactions/{{ $transaction['checkNumber'] }}/edit">Edit</a>
                            <a href="/transactions/{{ $transaction['checkNumber'] }}/delete">Delete</a>
                            {% endif %}
                        </td>
                    </tr>
                    {% endforeach %}
                    {% endif %}
                </tbody>
                <tfoot>
                    <tr>
                        <th colspan="4">Total Income:</th>
                        <td>{{ formatDollarAmount($totals['totalIncome'] ?? 0) }}</td>
                    </tr>
                    <tr>
                        <th colspan="4">Total Expense:</th>
                        <td>{{ formatDollarAmount($totals['totalExpenses'] ?? 0) }}</td>
                    </tr>
                    <tr>
                        <th colspan="4">Net Total:</th>
                        <td>{{ formatDollarAmount($totals['netTotal'] ?? 0) }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
{% endblock %}
