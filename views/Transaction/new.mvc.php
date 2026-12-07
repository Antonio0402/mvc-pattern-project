{% extends 'base.mvc.php' %}
{% block title %}New Transaction{% endblock %}
{% block content %}
    <h1>New Transaction</h1>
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
    <form action="/transactions/insert" method="post">
        {% include 'Transaction/form.mvc.php' %}
    </form>
{% endblock %}
