<nav class="side-bar">
	<div class="user-p">
		<img src="img/user.jpg">
		<h4><?php echo htmlspecialchars($_SESSION['full_name']); ?></h4>
		<small><?php echo htmlspecialchars($_SESSION['role']); ?></small>
	</div>
	<ul>
		<li>
			<a href="index.php">
				<i class="fa fa-desktop" aria-hidden="true"></i>
				<span>Dashboard</span>
			</a>
		</li>
		<?php if (isset($_SESSION['role']) && $_SESSION['role'] !== 'USER'): ?>
			<li>
				<a href="create_user.php">
					<i class="fa fa-user-plus" aria-hidden="true"></i>
					<span>Create User</span>
				</a>
			</li>
			</li>
		<?php endif; ?>
		<li>
			<a href="create_task.php">
				<i class="fa fa-plus-square" aria-hidden="true"></i>
				<span>Create Task</span>
			</a>
		</li>
		<li>
			<a href="tasks.php">
				<i class="fa fa-tasks" aria-hidden="true"></i>
				<span>My Tasks</span>
			</a>
		</li>
		<li>
			<a href="notifications.php">
				<i class="fa fa-envelope-o" aria-hidden="true"></i>
				<span>Notifications</span>
			</a>
		</li>
		<li>
			<a href="#">
				<i class="fa fa-comment-o" aria-hidden="true"></i>
				<span>Comment</span>
			</a>
		</li>
		<li>
			<a href="#">
				<i class="fa fa-info-circle" aria-hidden="true"></i>
				<span>About</span>
			</a>
		</li>
		<li>
			<a href="#">
				<i class="fa fa-cog" aria-hidden="true"></i>
				<span>Setting</span>
			</a>
		</li>
		<li>
			<a href="#">
				<i class="fa fa-power-off" aria-hidden="true"></i>
				<span>Logout</span>
			</a>
		</li>
	</ul>
</nav>