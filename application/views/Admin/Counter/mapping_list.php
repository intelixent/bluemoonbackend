<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <form id="counterMappingForm" method="post">

                    <input type="hidden" name="counter_id" value="<?php echo $counter_id; ?>">
                    <input type="hidden" name="year" value="<?php echo $year; ?>">
                    <input type="hidden" name="month" value="<?php echo $month; ?>">

                    <div class="accordion" id="accordionExample">
                        <div class="card">
                            <div class="card-header" id="headingOne">
                                <h5 class="mb-0">
                                    <button class="btn btn-link d-flex justify-content-between align-items-center w-100" type="button" data-toggle="collapse" data-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                                        Service Advisor
                                        <i class="fas fa-chevron-down"></i>
                                    </button>
                                </h5>
                            </div>

                            <div id="collapseOne" class="collapse show" aria-labelledby="headingOne" data-parent="#accordionExample">
                                <div class="card-body">
                                    <table class="table table-bordered myTable_2">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>Treatment Name</th>
                                                <th>Treatment Category</th>
                                                <th>Amount</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $i = 1;
                                            $sa_department = $this->db->get_where('counter_invoice_department', ['name' => 'SA', 'status' => 0])->row();
                                            $sa_id = $sa_department ? $sa_department->id : '';

                                            foreach ($treatments as $treatment): ?>
                                                <tr>
                                                    <td><?php echo $i; ?></td>
                                                    <td><?php echo $treatment['name']; ?></td>
                                                    <td><?php echo $treatment['category']; ?></td>
                                                    <td>
                                                        <input type="number" step="0.01" class="form-control" value="0"
                                                            name="amount[<?php echo $sa_id; ?>][<?php echo $treatment['sno']; ?>]">
                                                    </td>
                                                </tr>
                                            <?php
                                                $i++;
                                            endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mb-4">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Position</th>
                                    <th>Category</th>
                                    <th>Percentage</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($departments as $department): ?>
                                    <?php if (strcasecmp($department['name'], 'Body Shop') === 0): ?>
                                        <?php foreach ($categories as $category): ?>
                                            <?php if (strcasecmp($category['name'], 'Body shop') === 0): ?>
                                                <tr>
                                                    <td><?php echo $department['name']; ?></td>
                                                    <td><?php echo $category['name']; ?></td>
                                                    <td>
                                                        <input type="number" step="0.01" class="form-control" value="0"
                                                            name="percentage[<?php echo $department['id']; ?>][<?php echo $category['id']; ?>]">
                                                    </td>
                                                </tr>
                                            <?php endif; ?>
                                        <?php endforeach; ?>
                                    <?php elseif (strcasecmp($department['name'], 'Water Wash') === 0): ?>
                                        <?php foreach ($categories as $category): ?>
                                            <?php if (strcasecmp($category['name'], 'Water Wash') === 0): ?>
                                                <tr>
                                                    <td><?php echo $department['name']; ?></td>
                                                    <td><?php echo $category['name']; ?></td>
                                                    <td>
                                                        <input type="number" step="0.01" class="form-control" value="0"
                                                            name="percentage[<?php echo $department['id']; ?>][<?php echo $category['id']; ?>]">
                                                    </td>
                                                </tr>
                                            <?php endif; ?>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <?php foreach ($categories as $category): ?>
                                            <?php if (strcasecmp($category['name'], 'Body shop') !== 0 && strcasecmp($category['name'], 'Water Wash') !== 0): ?>
                                                <tr>
                                                    <td><?php echo $department['name']; ?></td>
                                                    <td><?php echo $category['name']; ?></td>
                                                    <td>
                                                        <input type="number" step="0.01" class="form-control" value="0"
                                                            name="percentage[<?php echo $department['id']; ?>][<?php echo $category['id']; ?>]">
                                                    </td>
                                                </tr>
                                            <?php endif; ?>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <button type="submit" class="btn btn-primary" style="float:right">Save</button>
                </form>
            </div>
        </div>
    </div>
</div>