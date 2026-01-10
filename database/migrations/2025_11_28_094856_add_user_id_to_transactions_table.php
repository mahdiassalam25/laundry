public function up()
{
Schema::table('transactions', function (Blueprint $table) {
if (!Schema::hasColumn('transactions', 'user_id')) {
$table->unsignedBigInteger('user_id')->after('id');
$table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
}
});
}

public function down()
{
Schema::table('transactions', function (Blueprint $table) {
if (Schema::hasColumn('transactions', 'user_id')) {
$table->dropForeign(['user_id']);
$table->dropColumn('user_id');
}
});
}