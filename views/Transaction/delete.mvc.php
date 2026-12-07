{% extends 'base.mvc.php' %}
{% block title %}Delete Transaction{% endblock %}
{% block content %}
    <h1>Are you sure deleting this Transaction</h1>
    <form action="/transactions/{{ $id }}/destroy" method="post">
        <button type="submit">Delete</button>
    </form>
    <a href="/transactions/{{ $slug }}">Cancel</a>
{% endblock %}
