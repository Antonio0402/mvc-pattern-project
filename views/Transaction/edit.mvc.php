{% extends 'base.mvc.php' %}
{% block title %}Edit Transaction{% endblock %}
{% block content %}
    <h1>Edit Transaction</h1>
    {% if (!empty($errors)): %}
        <ul>
            {% foreach ($errors as $field => $message): %}
                <li>
                    <strong>{{ $field }}:</strong>
                    {{ $message }}
                </li>
            {% endforeach %}
        </ul>
    {% endif %}
    <form action="/transactions/{{ $transaction['checkNumber'] ?? '' }}/update" method="post">
        {% include 'Transaction/form.mvc.php' %}
    </form>
    <a href="/transactions/{{ $slug ?? '' }}">Cancel</a>
{% endblock %}
